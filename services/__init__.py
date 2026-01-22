"""
Services package pentru Carbon Credits
"""
from .crm import crm_client, CRMClient, CRMConfig
from .auth import auth_service, AuthService, login_required

__all__ = [
    'crm_client',
    'CRMClient',
    'CRMConfig',
    'auth_service',
    'AuthService',
    'login_required'
]
