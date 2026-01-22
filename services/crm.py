"""
CRM API Client - Adaptat din PHP pentru Python/Flask
Gestionează comunicarea cu API-ul CRM pentru autentificare, dashboard, activități etc.
"""
import os
import requests
from typing import Optional, Dict, Any, List
from flask import session


class CRMConfig:
    """Configurare pentru API-ul CRM"""

    # URL-uri de bază pentru API
    ANDROID_BASE = os.environ.get('CRM_ANDROID_BASE', 'https://www.crm.cri.org.ro/androiddev_beta')
    LOGIN_URL = os.environ.get('CRM_LOGIN_URL', 'https://www.crm.cri.org.ro/apicrm/intern/login')
    DASHBOARD_URL = os.environ.get('CRM_DASHBOARD_URL', 'https://www.crm.cri.org.ro/apicrm/intern/dashboard_user')
    ACTIVITY_URL = os.environ.get('CRM_ACTIVITY_URL', 'https://www.crm.cri.org.ro/apicrm/intern/user_activity')
    ACTIONS_NEXT_URL = os.environ.get('CRM_ACTIONS_NEXT_URL', 'https://www.crm.cri.org.ro/apicrm/intern/actions_next')
    REGISTER_URL = os.environ.get('CRM_REGISTER_URL', 'https://www.crm.cri.org.ro/androiddev_beta/intern/register')

    # Chei API
    FIXED_TOKEN = os.environ.get('CRM_FIXED_TOKEN', '')
    MASTER_KEY = os.environ.get('CRM_MASTER_KEY', '')

    # Timeout pentru requests
    TIMEOUT = 25

    # SSL verification (poate fi dezactivat pentru dev local)
    VERIFY_SSL = os.environ.get('CRM_CURL_INSECURE', '').lower() not in ('1', 'true')


class CRMClient:
    """Client pentru API-ul CRM"""

    def __init__(self):
        self.config = CRMConfig()
        self._debug_log: List[Dict] = []

    def _log_debug(self, label: str, data: Dict) -> None:
        """Salvează informații de debug"""
        if len(self._debug_log) > 9:
            self._debug_log.pop(0)
        self._debug_log.append({
            'label': label,
            'data': data
        })

    def _post(self, url: str, data: Dict, headers: Optional[Dict] = None, timeout: int = None) -> Dict[str, Any]:
        """Efectuează un request POST"""
        timeout = timeout or self.config.TIMEOUT
        headers = headers or {}

        try:
            response = requests.post(
                url,
                data=data,
                headers=headers,
                timeout=timeout,
                verify=self.config.VERIFY_SSL
            )

            result = {
                'ok': 200 <= response.status_code < 300,
                'http': response.status_code,
                'error': None,
                'raw': response.text,
                'data': None
            }

            try:
                result['data'] = response.json()
            except:
                result['data'] = response.text

            if not result['ok']:
                self._log_debug(f'api_post {url}', result)

            return result

        except requests.exceptions.RequestException as e:
            result = {
                'ok': False,
                'http': 0,
                'error': str(e),
                'raw': None,
                'data': None
            }
            self._log_debug(f'api_post {url}', result)
            return result

    def _get(self, url: str, headers: Optional[Dict] = None, timeout: int = None) -> Dict[str, Any]:
        """Efectuează un request GET"""
        timeout = timeout or self.config.TIMEOUT
        headers = headers or {}

        try:
            response = requests.get(
                url,
                headers=headers,
                timeout=timeout,
                verify=self.config.VERIFY_SSL
            )

            result = {
                'ok': 200 <= response.status_code < 300,
                'http': response.status_code,
                'error': None,
                'raw': response.text,
                'data': None
            }

            try:
                result['data'] = response.json()
            except:
                result['data'] = response.text

            if not result['ok']:
                self._log_debug(f'api_get {url}', result)

            return result

        except requests.exceptions.RequestException as e:
            result = {
                'ok': False,
                'http': 0,
                'error': str(e),
                'raw': None,
                'data': None
            }
            self._log_debug(f'api_get {url}', result)
            return result

    def get_android_token(self) -> Dict[str, Any]:
        """
        Obține un token pentru rutele androiddev_beta.
        Dacă CRM_FIXED_TOKEN e setat, îl returnează; altfel cheamă /secured/authorize.
        """
        if self.config.FIXED_TOKEN:
            return {'ok': True, 'token': self.config.FIXED_TOKEN, 'source': 'fixed'}

        if not self.config.MASTER_KEY:
            return {'ok': False, 'error': 'CRM_MASTER_KEY not set'}

        url = f"{self.config.ANDROID_BASE.rstrip('/')}/secured/authorize"
        result = self._post(url, {'key': self.config.MASTER_KEY})

        if not result['ok'] or not result.get('data', {}).get('Token'):
            msg = result.get('error') or f"authorize failed, http={result['http']}"
            return {'ok': False, 'error': msg, 'raw': result.get('raw')}

        return {'ok': True, 'token': result['data']['Token'], 'source': 'authorize'}

    def login(self, email: str, password: str) -> Dict[str, Any]:
        """
        Login cu email și parolă.
        Returnează {ok, http, data, raw, error}
        """
        return self._post(self.config.LOGIN_URL, {'user': email, 'pass': password})

    def register(self, user_data: Dict[str, str]) -> Dict[str, Any]:
        """
        Înregistrare utilizator nou.
        user_data trebuie să conțină: name, email, phone, password, address, county, city, bio
        """
        return self._post(self.config.REGISTER_URL, user_data)

    def reset_password_request(self, email: str, api_key: str) -> Dict[str, Any]:
        """
        Solicită resetarea parolei (trimite email cu link).
        """
        url = f"{self.config.ANDROID_BASE.rstrip('/')}/{api_key}/reset"
        return self._post(url, {'email': email, 'user': email, 'action': 'request'})

    def reset_password_apply(self, token: str, user_id: str, new_password: str, api_key: str) -> Dict[str, Any]:
        """
        Aplică resetarea parolei cu token-ul primit pe email.
        """
        url = f"{self.config.ANDROID_BASE.rstrip('/')}/{api_key}/reset"
        return self._post(url, {
            'action': 'reset',
            'token': token,
            'userId': user_id,
            'password': new_password,
            'pass': new_password,
            'new_password': new_password
        })

    def get_dashboard_user(self, user_id: str, bearer: Optional[str] = None) -> Dict[str, Any]:
        """
        Obține datele dashboard pentru utilizatorul logat.
        Preferă bearer token, fallback la androiddev_beta.
        """
        # 1) Încearcă cu Bearer token
        if bearer:
            headers = {'Authorization': f'Bearer {bearer}'}
            result = self._post(self.config.DASHBOARD_URL, {'user_id': user_id}, headers)
            if result['ok']:
                return result

        # 2) Fallback: androiddev_beta cu token
        tok = self.get_android_token()
        if not tok['ok']:
            return {
                'ok': False,
                'http': 0,
                'error': tok.get('error', 'could not get token'),
                'raw': None,
                'data': None
            }

        token = tok['token']
        url = f"{self.config.ANDROID_BASE.rstrip('/')}/{token}/dashboard_user/{user_id}"
        return self._post(url, {})

    def get_user_activity(self, user_id: str, bearer: Optional[str] = None, api_key: Optional[str] = None) -> Dict[str, Any]:
        """
        Obține activitățile utilizatorului.
        """
        # 1) Bearer-first
        if bearer:
            headers = {'Authorization': f'Bearer {bearer}'}
            result = self._post(self.config.ACTIVITY_URL, {'user_id': str(user_id)}, headers)
            if result['ok'] and isinstance(result.get('data'), (list, dict)):
                return result

        # 2) Fallback: API_KEY
        if api_key:
            url = f"{self.config.ANDROID_BASE.rstrip('/')}/{api_key}/user_activity/{user_id}"
            result = self._get(url)
            if result['ok'] and isinstance(result.get('data'), (list, dict)):
                return result

        # 3) Fallback: Token din authorize
        tok = self.get_android_token()
        if not tok['ok']:
            return {
                'ok': False,
                'http': 0,
                'error': tok.get('error', 'could not get token'),
                'raw': None,
                'data': None
            }

        token = tok['token']
        url = f"{self.config.ANDROID_BASE.rstrip('/')}/{token}/user_activity/{user_id}"
        return self._get(url)

    def get_actions_next(self, limit: int = 12, bearer: Optional[str] = None, api_key: Optional[str] = None) -> Dict[str, Any]:
        """
        Obține evenimentele publice următoare.
        """
        # 1) Bearer-first
        if bearer:
            headers = {'Authorization': f'Bearer {bearer}'}
            result = self._post(self.config.ACTIONS_NEXT_URL, {'limit': limit}, headers)
            if result['ok'] and isinstance(result.get('data'), (list, dict)):
                return result

        # 2) API_KEY fallback
        if api_key:
            base = f"{self.config.ANDROID_BASE.rstrip('/')}/{api_key}"
            for endpoint in ['/get_actions_next', '/actions_next']:
                result = self._get(f"{base}{endpoint}")
                if result['ok'] and isinstance(result.get('data'), (list, dict)):
                    return result

        # 3) Token fallback
        tok = self.get_android_token()
        if tok['ok']:
            base = f"{self.config.ANDROID_BASE.rstrip('/')}/{tok['token']}"
            for endpoint in ['/get_actions_next', '/actions_next']:
                result = self._get(f"{base}{endpoint}")
                if result['ok'] and isinstance(result.get('data'), (list, dict)):
                    return result
            return result

        return {'ok': False, 'http': 0, 'error': 'android base missing (token/api_key)', 'data': None}

    def get_user_filter_actions(self, user_id: str) -> Dict[str, Any]:
        """
        Obține acțiunile filtrate pentru un utilizator specific.
        Endpoint: /intern/filter_actions/{USER_ID}/
        """
        url = f"{self.config.ANDROID_BASE.rstrip('/')}/intern/filter_actions/{user_id}/"
        result = self._get(url, {'Accept': 'application/json'})

        if result['ok'] and isinstance(result.get('data'), (list, dict)):
            return {'ok': True, 'data': result['data'], 'source': 'android-intern', 'error': None}

        return {
            'ok': False,
            'data': result.get('data'),
            'source': 'android-intern',
            'error': result.get('error') or f"HTTP {result.get('http', 0)}"
        }

    def action_enroll(self, user_id: str, action_id: str, api_key: Optional[str] = None) -> Dict[str, Any]:
        """
        Înscrie utilizatorul la o acțiune (voluntariat/participare).
        """
        fields = {
            'userId': str(user_id),
            'uid': str(user_id),
            'actionId': str(action_id),
            'action_id': str(action_id)
        }

        if api_key:
            url = f"{self.config.ANDROID_BASE.rstrip('/')}/{api_key}/action_implic/user"
            result = self._post(url, fields, {'Accept': 'application/json'})
            if result['ok']:
                return result

        tok = self.get_android_token()
        if tok['ok']:
            url = f"{self.config.ANDROID_BASE.rstrip('/')}/{tok['token']}/action_implic/user"
            return self._post(url, fields, {'Accept': 'application/json'})

        return {'ok': False, 'http': 0, 'error': 'android base missing (token/api_key)', 'raw': None, 'data': None}

    def action_unenroll(self, user_id: str, action_id: str, api_key: Optional[str] = None) -> Dict[str, Any]:
        """
        Dezînscrie utilizatorul de la o acțiune.
        """
        fields = {
            'userId': str(user_id),
            'uid': str(user_id),
            'actionId': str(action_id),
            'action_id': str(action_id)
        }

        if api_key:
            url = f"{self.config.ANDROID_BASE.rstrip('/')}/{api_key}/action_dezimplic/user"
            result = self._post(url, fields, {'Accept': 'application/json'})
            if result['ok']:
                return result

        tok = self.get_android_token()
        if tok['ok']:
            url = f"{self.config.ANDROID_BASE.rstrip('/')}/{tok['token']}/action_dezimplic/user"
            return self._post(url, fields, {'Accept': 'application/json'})

        return {'ok': False, 'http': 0, 'error': 'android base missing (token/api_key)', 'raw': None, 'data': None}

    @staticmethod
    def extract_user_id(payload: Dict) -> Optional[str]:
        """
        Extrage ID-ul utilizatorului din payload-ul de login.
        Încearcă mai multe chei uzuale.
        """
        # Chei directe
        for key in ['UserID', 'user_id', 'ID', 'id', 'Uid', 'uid', 'uId']:
            if payload.get(key):
                return str(payload[key])

        # Nested în 'data'
        if isinstance(payload.get('data'), dict):
            for key in ['UserID', 'user_id', 'ID', 'id']:
                if payload['data'].get(key):
                    return str(payload['data'][key])

        # Nested în 'user'
        if isinstance(payload.get('user'), dict):
            for key in ['UserID', 'user_id', 'ID', 'id']:
                if payload['user'].get(key):
                    return str(payload['user'][key])

        return None


# Instanță globală
crm_client = CRMClient()
