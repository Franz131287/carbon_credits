#!/usr/bin/env python3
"""
Script de test pentru API-ul CRM
Testează endpoint-urile disponibile și afișează datele returnate
"""
import os
import json
from dotenv import load_dotenv

# Încarcă variabilele de mediu
load_dotenv()

# Importă clientul CRM
from services.crm import crm_client

def print_result(name, result):
    """Afișează rezultatul formatat"""
    print(f"\n{'='*60}")
    print(f"📌 {name}")
    print(f"{'='*60}")
    print(f"OK: {result.get('ok')}")
    print(f"HTTP: {result.get('http')}")
    if result.get('error'):
        print(f"Error: {result.get('error')}")
    print(f"\nData:")
    if result.get('data'):
        print(json.dumps(result.get('data'), indent=2, ensure_ascii=False, default=str))
    else:
        print("(no data)")
    print()

def main():
    print("\n" + "="*60)
    print("🔍 TEST CRM API ENDPOINTS")
    print("="*60)

    # 1. Test get_android_token
    print("\n1️⃣ Testing: get_android_token()")
    token_result = crm_client.get_android_token()
    print_result("Android Token", token_result)

    api_token = token_result.get('token') if token_result.get('ok') else None

    # 2. Test get_actions_next (evenimente publice)
    print("\n2️⃣ Testing: get_actions_next(limit=5)")
    actions_result = crm_client.get_actions_next(limit=5, api_key=api_token)
    print_result("Actions Next (Evenimente)", actions_result)

    # 3. Test login cu credențiale de test (dacă avem)
    print("\n3️⃣ Testing: login() - necesită credențiale valide")
    # Nu facem login real fără credențiale
    print("   ⚠️  Skipped - necesită email/parolă reale")

    # 4. Test get_user_filter_actions (dacă avem un user_id)
    print("\n4️⃣ Testing: get_user_filter_actions(user_id='1')")
    filter_result = crm_client.get_user_filter_actions('1')
    print_result("User Filter Actions", filter_result)

    # 5. Afișează configurația
    print("\n" + "="*60)
    print("⚙️  CONFIGURAȚIE CURENTĂ")
    print("="*60)
    print(f"ANDROID_BASE: {crm_client.config.ANDROID_BASE}")
    print(f"LOGIN_URL: {crm_client.config.LOGIN_URL}")
    print(f"DASHBOARD_URL: {crm_client.config.DASHBOARD_URL}")
    print(f"ACTIVITY_URL: {crm_client.config.ACTIVITY_URL}")
    print(f"MASTER_KEY: {'***' + crm_client.config.MASTER_KEY[-4:] if crm_client.config.MASTER_KEY else 'NOT SET'}")
    print(f"VERIFY_SSL: {crm_client.config.VERIFY_SSL}")

    print("\n✅ Test complet!")

if __name__ == '__main__':
    main()
