"""
Configurare aplicație Flask
"""
import os
from dotenv import load_dotenv

load_dotenv()


class Config:
    """Configurare de bază"""
    SECRET_KEY = os.environ.get('SECRET_KEY') or 'dev-secret-key-change-in-production'

    # CRM API Configuration - Endpoint-uri principale
    CRM_ANDROID_BASE = os.environ.get('CRM_ANDROID_BASE', 'https://www.crm.cri.org.ro/androiddev_beta')
    CRM_LOGIN_URL = os.environ.get('CRM_LOGIN_URL', 'https://www.crm.cri.org.ro/apicrm/intern/login')
    CRM_DASHBOARD_URL = os.environ.get('CRM_DASHBOARD_URL', 'https://www.crm.cri.org.ro/apicrm/intern/dashboard_user')
    CRM_ACTIVITY_URL = os.environ.get('CRM_ACTIVITY_URL', 'https://www.crm.cri.org.ro/apicrm/intern/user_activity')
    CRM_ACTIONS_NEXT_URL = os.environ.get('CRM_ACTIONS_NEXT_URL', 'https://www.crm.cri.org.ro/apicrm/intern/actions_next')
    CRM_REGISTER_URL = os.environ.get('CRM_REGISTER_URL', 'https://www.crm.cri.org.ro/androiddev_beta/intern/register')

    # CRM API Keys - trebuie configurate în .env
    CRM_FIXED_TOKEN = os.environ.get('CRM_FIXED_TOKEN', '')
    CRM_MASTER_KEY = os.environ.get('CRM_MASTER_KEY', '')
    CRM_API_KEY = os.environ.get('CRM_API_KEY', '')

    # CRM Request settings
    CRM_TIMEOUT = int(os.environ.get('CRM_TIMEOUT', '25'))
    CRM_VERIFY_SSL = os.environ.get('CRM_CURL_INSECURE', '').lower() not in ('1', 'true')

    # Session configuration
    SESSION_TYPE = 'filesystem'
    PERMANENT_SESSION_LIFETIME = 86400  # 24 hours


class DevelopmentConfig(Config):
    """Configurare dezvoltare"""
    DEBUG = True
    # În dezvoltare, SSL poate fi dezactivat
    CRM_VERIFY_SSL = os.environ.get('CRM_CURL_INSECURE', '').lower() in ('1', 'true')


class ProductionConfig(Config):
    """Configurare producție"""
    DEBUG = False
    # În producție, SSL trebuie activat
    CRM_VERIFY_SSL = True


config = {
    'development': DevelopmentConfig,
    'production': ProductionConfig,
    'default': DevelopmentConfig
}
