"""
Serviciu de autentificare pentru Flask
Gestionează login, logout, signup, reset password și sesiuni
"""
from functools import wraps
from typing import Optional, Dict, Any, Tuple
from flask import session, redirect, url_for, flash, request
from .crm import crm_client, CRMClient


class AuthService:
    """Serviciu pentru autentificare și gestionarea sesiunilor"""

    @staticmethod
    def login(email: str, password: str) -> Tuple[bool, str, Optional[Dict]]:
        """
        Autentifică utilizatorul cu email și parolă.
        Returnează (success, message, user_data)
        """
        if not email or not password:
            return False, 'Completează email și parola.', None

        # Apel la API-ul CRM
        result = crm_client.login(email, password)

        if not result['ok']:
            # Extrage mesajul de eroare din răspuns
            api_msg = ''
            data = result.get('data')

            if isinstance(data, list) and len(data) > 0:
                api_msg = data[0].get('msg') or data[0].get('error', '')
            elif isinstance(data, dict):
                api_msg = data.get('msg') or data.get('error', '')

            msg = api_msg or result.get('error') or f"Autentificare eșuată (HTTP {result.get('http', 0)})."
            return False, msg, None

        # Normalizează payload-ul
        payload = result.get('data')

        # Dacă payload e string, încearcă să-l decodezi
        if isinstance(payload, str):
            import json
            try:
                payload = json.loads(payload)
            except:
                pass

        # Dacă payload e listă cu un singur element
        if isinstance(payload, list) and len(payload) > 0:
            first = payload[0]
        elif isinstance(payload, dict):
            first = payload
        else:
            first = {}

        # Extrage ID-ul utilizatorului
        user_id = CRMClient.extract_user_id(first)

        if not user_id:
            return False, 'Nu am putut identifica ID-ul utilizatorului din răspuns.', None

        # Construiește datele utilizatorului
        user_data = {
            'id': user_id,
            'email': first.get('email') or email,
            'name': first.get('name', ''),
            'avatar': first.get('avatar', ''),
            'token': first.get('token', ''),
            'bearer': first.get('bearer', ''),
            'profile': first
        }

        # Salvează în sesiune
        AuthService._save_session(user_data)

        # Încearcă să obțină API key pentru sesiune
        tok = crm_client.get_android_token()
        if tok.get('ok') and tok.get('token'):
            session['API_KEY'] = tok['token']
            session['CRM_ANDROID_KEY'] = tok['token']

        return True, 'Autentificare reușită.', user_data

    @staticmethod
    def _save_session(user_data: Dict) -> None:
        """Salvează datele utilizatorului în sesiune"""
        session['user'] = user_data
        session['uid'] = user_data.get('id')
        session['user_id'] = user_data.get('id')

        if user_data.get('bearer'):
            session['BEARER'] = user_data['bearer']

    @staticmethod
    def logout() -> None:
        """Deconectează utilizatorul"""
        # Șterge toate datele din sesiune
        keys_to_remove = [
            'user', 'uid', 'user_id', 'BEARER',
            'API_KEY', 'CRM_ANDROID_KEY', 'ANDROID_API_KEY'
        ]
        for key in keys_to_remove:
            session.pop(key, None)

        # Șterge întreaga sesiune
        session.clear()

    @staticmethod
    def register(user_data: Dict[str, str]) -> Tuple[bool, str]:
        """
        Înregistrează un utilizator nou.
        user_data trebuie să conțină: name, email, phone, password, address, county, city, bio
        Returnează (success, message)
        """
        required_fields = ['name', 'email', 'password']
        for field in required_fields:
            if not user_data.get(field):
                return False, f'Câmpul {field} este obligatoriu.'

        # Validare email
        email = user_data.get('email', '')
        if '@' not in email or '.' not in email:
            return False, 'Email invalid.'

        # Validare parolă
        password = user_data.get('password', '')
        if len(password) < 6:
            return False, 'Parola trebuie să aibă minim 6 caractere.'

        # Apel la API
        result = crm_client.register(user_data)

        if not result['ok']:
            data = result.get('data')
            if isinstance(data, dict):
                msg = data.get('message') or data.get('error') or f"Înregistrare eșuată (HTTP {result.get('http', 0)})."
            else:
                msg = f"Înregistrare eșuată (HTTP {result.get('http', 0)})."
            return False, msg

        # Verifică răspunsul pentru succes
        data = result.get('data')
        if isinstance(data, dict):
            if data.get('success') or (data.get('status') and int(data.get('status', 0)) == 1):
                return True, data.get('message', 'Cont creat cu succes.')

        # Dacă HTTP e OK, considerăm succes
        return True, 'Cont creat cu succes.'

    @staticmethod
    def request_password_reset(email: str) -> Tuple[bool, str]:
        """
        Solicită resetarea parolei (trimite email cu link).
        Returnează (success, message)
        """
        if not email:
            return False, 'Te rugăm să introduci adresa de email.'

        if '@' not in email or '.' not in email:
            return False, 'Adresa de email nu are un format valid.'

        # Obține API key
        api_key = session.get('API_KEY') or session.get('CRM_ANDROID_KEY')
        if not api_key:
            tok = crm_client.get_android_token()
            if tok.get('ok'):
                api_key = tok['token']

        if not api_key:
            return False, 'Configurare API lipsă. Contactează administratorul.'

        result = crm_client.reset_password_request(email, api_key)

        if not result['ok']:
            return False, 'Nu s-a putut contacta serverul. Încearcă din nou.'

        # Pentru securitate, returnăm întotdeauna un mesaj generic
        return True, 'Dacă există un cont pentru acest email, vei primi în câteva momente un link de resetare.'

    @staticmethod
    def apply_password_reset(token: str, user_id: str, new_password: str, confirm_password: str) -> Tuple[bool, str]:
        """
        Aplică resetarea parolei.
        Returnează (success, message)
        """
        if not token:
            return False, 'Linkul de resetare este incomplet sau lipsă.'

        if not new_password or not confirm_password:
            return False, 'Completează ambele câmpuri de parolă.'

        if new_password != confirm_password:
            return False, 'Parolele nu coincid.'

        if len(new_password) < 6:
            return False, 'Parola trebuie să conțină cel puțin 6 caractere.'

        # Obține API key
        api_key = session.get('API_KEY') or session.get('CRM_ANDROID_KEY')
        if not api_key:
            tok = crm_client.get_android_token()
            if tok.get('ok'):
                api_key = tok['token']

        if not api_key:
            return False, 'Configurare API lipsă. Contactează administratorul.'

        result = crm_client.reset_password_apply(token, user_id, new_password, api_key)

        if not result['ok']:
            return False, 'Nu s-a putut contacta serverul. Încearcă din nou.'

        # Verifică răspunsul
        data = result.get('data')
        raw = (result.get('raw') or '').lower()

        success_indicators = ['success', 'parola a fost resetata', 'resetat']
        if isinstance(data, dict):
            status = (data.get('status') or '').lower()
            if status in ['ok', 'success']:
                return True, 'Parola ta a fost resetată!'

        for indicator in success_indicators:
            if indicator in raw:
                return True, 'Parola ta a fost resetată!'

        # Verifică erori
        error_msg = ''
        if isinstance(data, dict) and data.get('error'):
            error_msg = data['error']
        elif isinstance(result.get('raw'), str):
            error_msg = result['raw']

        error_lower = error_msg.lower()
        if 'token' in error_lower and ('invalid' in error_lower or 'expirat' in error_lower):
            return False, 'Linkul de resetare este invalid sau a expirat. Solicită unul nou.'

        return False, error_msg or 'Nu am putut reseta parola. Încearcă din nou.'

    @staticmethod
    def is_authenticated() -> bool:
        """Verifică dacă utilizatorul este autentificat"""
        return 'user' in session and session['user'] is not None

    @staticmethod
    def get_current_user() -> Optional[Dict]:
        """Returnează utilizatorul curent din sesiune"""
        return session.get('user')

    @staticmethod
    def get_user_id() -> Optional[str]:
        """Returnează ID-ul utilizatorului curent"""
        user = session.get('user')
        if user:
            return user.get('id')
        return session.get('uid') or session.get('user_id')

    @staticmethod
    def get_bearer() -> Optional[str]:
        """Returnează bearer token-ul din sesiune"""
        user = session.get('user')
        if user and user.get('bearer'):
            return user['bearer']
        return session.get('BEARER')

    @staticmethod
    def get_api_key() -> Optional[str]:
        """Returnează API key-ul din sesiune"""
        return session.get('API_KEY') or session.get('CRM_ANDROID_KEY') or session.get('ANDROID_API_KEY')


def login_required(f):
    """Decorator pentru rute care necesită autentificare"""
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if not AuthService.is_authenticated():
            flash('Trebuie să fii autentificat pentru a accesa această pagină.', 'error')
            return redirect(url_for('login', next=request.url))
        return f(*args, **kwargs)
    return decorated_function


# Instanță globală
auth_service = AuthService()
