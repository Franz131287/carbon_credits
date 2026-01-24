"""
Carbon Credits - Aplicație Flask
Creștem România Împreună
"""
import os
from flask import Flask, render_template, redirect, url_for, request, flash, session
from flask_login import LoginManager, UserMixin, login_user, logout_user, login_required, current_user
from config import config
from services import crm_client, auth_service, AuthService

# Inițializare aplicație
app = Flask(__name__)
app.config.from_object(config[os.environ.get('FLASK_ENV', 'development')])

# Inițializare Flask-Login
login_manager = LoginManager()
login_manager.init_app(app)
login_manager.login_view = 'login'
login_manager.login_message = 'Trebuie să fiți autentificat pentru a accesa această pagină.'
login_manager.login_message_category = 'warning'


# ============================================
# MODEL UTILIZATOR
# ============================================
class User(UserMixin):
    """Model utilizator pentru Flask-Login"""

    def __init__(self, id, email, name, company_name=None, user_type='individual', created_at=None):
        self.id = id
        self.email = email
        self.name = name
        self.company_name = company_name
        self.user_type = user_type
        self.created_at = created_at

    @staticmethod
    def get(user_id):
        """Obține utilizator din sesiune/CRM"""
        # TODO: Implementare reală - preluare din CRM API
        if 'user_data' in session:
            data = session['user_data']
            if str(data.get('id')) == str(user_id):
                return User(
                    id=data['id'],
                    email=data['email'],
                    name=data['name'],
                    company_name=data.get('company_name'),
                    user_type=data.get('user_type', 'individual'),
                    created_at=data.get('created_at')
                )
        return None


@login_manager.user_loader
def load_user(user_id):
    """Callback pentru Flask-Login"""
    return User.get(user_id)


# ============================================
# SERVICII CRM (integrare reală)
# ============================================
class CRMService:
    """Wrapper pentru serviciul CRM - păstrat pentru compatibilitate"""

    @staticmethod
    def get_projects(filters=None, page=1, per_page=10):
        """
        Obține lista de proiecte din CRM
        TODO: Integrare cu endpoint real când va fi disponibil
        """
        # Date demo până la integrarea completă
        projects = [
            {'id': 'CRI-2025-1-P88', 'name': 'Reforestation and Forest Habitat Restoration Program in Baciu, Cluj', 'methodology': 'Forest Revitalization', 'status': 'Credited'},
            {'id': 'CRI-2025-1-P87', 'name': 'Forest Revitalization Plan for the Runcu Area', 'methodology': 'Forest Revitalization', 'status': 'Cancelled'},
            {'id': 'CRI-2025-2-P07', 'name': 'No-Till Climate-Smart Farming Program - Ostrov', 'methodology': 'Regenerative Agriculture', 'status': 'Pending'},
            {'id': 'CRI-2025-1-P86', 'name': 'Forest Fund Conservation and Expansion Project in Izvoarele', 'methodology': 'Forest Revitalization', 'status': 'Validated'},
            {'id': 'CRI-2025-2-P06', 'name': 'Soil Regeneration and Low-Impact Agriculture Initiative in Cobadin', 'methodology': 'Regenerative Agriculture', 'status': 'Credited'},
            {'id': 'CRI-2025-1-P85', 'name': 'Topraisar Woodland Recovery and Biodiversity Enhancement Initiative', 'methodology': 'Forest Revitalization', 'status': 'Retired'},
            {'id': 'CRI-2025-1-P84', 'name': 'Transylvanian Woodland Restoration and Carbon Sequestration Project', 'methodology': 'Forest Revitalization', 'status': 'Validated'},
            {'id': 'CRI-2025-1-P83', 'name': 'Bicaz-Chei Native Forest Expansion', 'methodology': 'Forest Revitalization', 'status': 'Pending'},
            {'id': 'CRI-2025-2-P05', 'name': 'Sustainable Farmland Revitalization and Carbon Capture Plan for Cumpăna, Constanța', 'methodology': 'Regenerative Agriculture', 'status': 'Validated'},
            {'id': 'CRI-2025-1-P82', 'name': 'Carpathian Forest Regeneration and Climate Resilience Plan', 'methodology': 'Forest Revitalization', 'status': 'Credited'},
        ]
        return {
            'projects': projects,
            'pagination': {
                'page': page,
                'per_page': per_page,
                'total': 76,
                'pages': 8
            }
        }

    @staticmethod
    def get_stats():
        """Obține statistici generale"""
        return {
            'projects_count': 44,
            'co2_measured': 186937
        }

    @staticmethod
    def get_planting_projects(only_future=True):
        """
        Obține lista de proiecte de plantare pentru adopt-tree
        TODO: Integrare cu endpoint real când va fi disponibil

        Args:
            only_future: Dacă True, returnează doar proiectele cu date viitoare
        """
        from datetime import datetime

        # Date demo până la integrarea completă
        all_projects = [
            {
                'id': 'sura-mare',
                'name': 'Acțiune de plantare în Șura Mare, Sibiu',
                'date': '12 octombrie 2025',
                'date_raw': datetime(2025, 10, 12),
                'price_per_tree': 5
            },
            {
                'id': 'timisoara',
                'name': 'Plantare comunitară în Timișoara',
                'date': '16 octombrie 2025',
                'date_raw': datetime(2025, 10, 16),
                'price_per_tree': 5
            },
            {
                'id': 'cumpana',
                'name': 'Acțiune de reîmpădurire a comunei Cumpăna, Constanța',
                'date': '25 aprilie 2026',
                'date_raw': datetime(2026, 4, 25),
                'price_per_tree': 5
            },
            {
                'id': 'brasov',
                'name': 'Reîmpădurire zona periurbană Brașov',
                'date': '8 mai 2026',
                'date_raw': datetime(2026, 5, 8),
                'price_per_tree': 5
            },
            {
                'id': 'cluj',
                'name': 'Plantare în pădurea comunitară Cluj-Napoca',
                'date': '15 mai 2026',
                'date_raw': datetime(2026, 5, 15),
                'price_per_tree': 5
            }
        ]

        if only_future:
            today = datetime.now()
            return [p for p in all_projects if p['date_raw'] > today]

        return all_projects

    @staticmethod
    def get_portfolio(user_id):
        """Obține portofoliul utilizatorului"""
        # Încearcă să obțină date reale din CRM
        bearer = auth_service.get_bearer()
        api_key = auth_service.get_api_key()

        result = crm_client.get_user_activity(user_id, bearer=bearer, api_key=api_key)

        if result['ok'] and isinstance(result.get('data'), (list, dict)):
            # Procesează datele reale
            activities = result['data'] if isinstance(result['data'], list) else [result['data']]
            # TODO: Transformă activities în format portfolio

        # Fallback la date demo
        return {
            'forest_credits': 36,
            'agriculture_credits': 12,
            'total_co2_offset': 216,
            'orders': [
                {'id': 'CRI-000872', 'quantity': 6, 'total': 222.00, 'methodology': 'Forest Revitalization', 'status': 'CREDITED'},
                {'id': 'CRI-000653', 'quantity': 4, 'total': 148.00, 'methodology': 'Regenerative Agriculture', 'status': 'CREDITED'},
                {'id': 'CRI-000524', 'quantity': 12, 'total': 444.00, 'methodology': 'Forest Revitalization', 'status': 'CREDITED'},
                {'id': 'CRI-000411', 'quantity': 8, 'total': 296.00, 'methodology': 'Forest Revitalization', 'status': 'CREDITED'},
                {'id': 'CRI-000312', 'quantity': 8, 'total': 296.00, 'methodology': 'Regenerative Agriculture', 'status': 'CREDITED'},
            ]
        }

    @staticmethod
    def get_project_details(project_id):
        """Obține detalii proiect"""
        return {
            'id': project_id,
            'name': 'Reforestation and Forest Habitat Restoration Program in Baciu, Cluj',
            'methodology': 'Forest Revitalization',
            'status': 'Credited',
            'location': 'Baciu, Cluj County, Romania',
            'area': '150 hectares',
            'co2_potential': '2,500 tCO2eq',
            'description': 'This project focuses on restoring degraded forest land...'
        }

    @staticmethod
    def get_dashboard_data(user_id):
        """Obține date dashboard din CRM"""
        bearer = auth_service.get_bearer()
        result = crm_client.get_dashboard_user(user_id, bearer=bearer)

        if result['ok']:
            return result.get('data')
        return None


crm = CRMService()


# ============================================
# FILTRE JINJA2 PERSONALIZATE
# ============================================
@app.template_filter('number_format')
def number_format_filter(value, decimals=0):
    """Format număr cu separator mii"""
    if value is None:
        return ''
    if decimals > 0:
        return f"{value:,.{decimals}f}".replace(',', '.')
    return f"{value:,}".replace(',', '.')


# ============================================
# TRADUCERI
# ============================================
TRANSLATIONS = {
    'en': {
        # Navigation
        'nav.overview': 'Overview',
        'nav.carbon_portfolio': 'Carbon Portfolio',
        'nav.about_us': 'About Us',
        'nav.get_in_touch': 'Get in Touch',
        'nav.login': 'Log In',
        'nav.create_account': 'Create Account',
        'nav.logout': 'Log out',
        'nav.projects_development': 'Projects in development',
        'nav.portfolio': 'Portfolio',
        'nav.checkout': 'Checkout',

        # Dashboard
        'dashboard.help_numbers': '[THE HELP IN NUMBERS]',
        'dashboard.certified_impact': 'Certified climate impact',
        'dashboard.impact_description': 'Our verified environmental results are grounded in transparent, science-based metrics that demonstrate the real impact of our projects. From carbon captured through regenerative agriculture to emissions reduced by revitalized forests, each figure reflects measurable progress toward a more sustainable and resilient planet.',
        'dashboard.projects_led': 'Projects led by us',
        'dashboard.measured_outcomes': 'Measured CO₂ outcomes',
        'dashboard.projects': 'projects',
        'dashboard.measured': 'tCO2eq measured',
        'dashboard.project_id': 'Project ID',
        'dashboard.project_name': 'Project name',
        'dashboard.methodology': 'Methodology',
        'dashboard.status': 'Status',
        'dashboard.search': 'Search',
        'dashboard.forest_revitalization': 'Forest Revitalization',
        'dashboard.regenerative_agriculture': 'Regenerative Agriculture',
        'dashboard.latest': 'Latest',
        'dashboard.earliest': 'Earliest',
        'dashboard.alphabetical_az': 'Alphabetical A-Z',
        'dashboard.alphabetical_za': 'Alphabetical Z-A',
        'dashboard.in_pending': 'In pending',
        'dashboard.no_projects': 'No projects found',
        'dashboard.page_size': 'Page size',

        # Status
        'status.validated': 'Validated',
        'status.pending': 'Pending',
        'status.credited': 'Credited',
        'status.cancelled': 'Cancelled',
        'status.retired': 'Retired',

        # Portfolio
        'portfolio.account_created': 'Account created',
        'portfolio.total_co2_offset': 'Total Carbon Emissions Offset',
        'portfolio.tonnes_co2': 'tonnes CO₂',
        'portfolio.credits': 'credits',
        'portfolio.order_history': 'Order history',
        'portfolio.explore_collection': '[EXPLORE YOUR COLLECTION OF CARBON CREDITS]',
        'portfolio.order_id': 'Order ID',
        'portfolio.transaction_id': 'Transaction ID',
        'portfolio.carbon_credits_num': 'Number of Carbon Credits',
        'portfolio.order_total': 'Order Total',
        'portfolio.quantity': 'Quantity',
        'portfolio.amount': 'Amount',
        'portfolio.no_orders': 'No orders found',
        'portfolio.order_details': 'Order details',
        'portfolio.number_credits': 'Number of Credits',
        'portfolio.credit_price': 'Credit Price',
        'portfolio.estimated_offset': 'Estimated Carbon Offset',
        'portfolio.co_benefits': 'Co-Benefits',
        'portfolio.attachments': 'Attachments',
        'portfolio.download': 'Download',
        'portfolio.payment_method': 'Payment method',
        'portfolio.credit_debit_card': 'Credit or debit card',
        'portfolio.one_time_contribution': 'One-time Climate Contribution',

        # Checkout
        'checkout.support_climate': '[SUPPORT CLIMATE ACTION TODAY]',
        'checkout.title': 'Checkout',
        'checkout.step1': 'Fill your annual footprint',
        'checkout.step1_desc': '1 carbon credit = 1 metric tonne of CO2 equivalent (tCO2e)',
        'checkout.step2': 'How frequently would you like to make a contribution?',
        'checkout.step3': 'What action do you want to get involved in?',
        'checkout.annual_footprint': 'Annual footprint (tCO2)',
        'checkout.total_contribution': 'Total contribution (EUR)',
        'checkout.one_time_payment': 'One - time payment',
        'checkout.monthly': 'Monthly',
        'checkout.cost_per_tonne': 'Cost per tonne',
        'checkout.forest_desc_1': 'Restore and expand Romania\'s forests, supporting biodiversity and ecosystem health.',
        'checkout.forest_desc_2': 'Plant trees for long-term carbon capture while stabilizing soils and improving air quality.',
        'checkout.forest_desc_3': 'Ensure lasting impact through year-round care and measurable reforestation efforts.',
        'checkout.agriculture_desc_1': 'Build resilient, productive, and sustainable farming systems in collaboration with local communities.',
        'checkout.agriculture_desc_2': 'Restore soil health, increase biodiversity, and capture carbon naturally through regenerative practices.',
        'checkout.agriculture_desc_3': 'Generate measurable environmental benefits and support farmers in adapting to climate change.',
        'checkout.offset_tonnes': 'Offset',
        'checkout.tonnes_carbon': 'tonnes of carbon for',
        'checkout.credits_from': 'credits from',
        'checkout.certificate_note': 'After checkout, you\'ll receive a printable certificate and access to the portfolio to manage your contribution.',
        'checkout.account_data': 'Account data',
        'checkout.payment_method': 'Payment method',
        'checkout.credit_debit_card': 'Credit or debit card',
        'checkout.name_on_card': 'Name on card',
        'checkout.card_number': 'Card number',
        'checkout.expiration_date': 'Expiration date (MM/YY)',
        'checkout.cvv': 'CVV',
        'checkout.summary': 'Summary',
        'checkout.one_time_contribution': 'One-time Climate Contribution',
        'checkout.carbon_credits': 'Carbon Credits',
        'checkout.discount': 'Discount',
        'checkout.subtotal': 'Subtotal',
        'checkout.tax': 'Tax',
        'checkout.order_total': 'Order total',
        'checkout.confirm_payment': 'Confirm payment',
        'checkout.discount_code': 'Discount code',
        'checkout.apply': 'Apply',
        'checkout.discount_success': 'Discount code successfully applied!',

        # Footer
        'footer.contact': 'contact',
        'footer.address': 'address',
        'footer.social': 'social',
        'footer.address_text': 'St. Ciucaș No. 54, Săcele,<br>Brașov County, Romania',
        'footer.privacy_policy': 'Privacy Policy',
        'footer.terms_conditions': 'Terms and Conditions',

        # Common
        'common.page': 'Page',
        'common.of': 'of',
        'common.to': 'to',
        'common.buy_now': 'Buy Now',
        'common.learn_more': 'Learn More',

        # Index Page - Hero
        'index.hero_title': 'The currency that holds the key for',
        'index.hero_title_highlight': 'a cleaner future',
        'index.hero_description': 'Purchase verified carbon credits that deliver real, measurable impact. Each credit is securely recorded on the blockchain, ensuring full transparency, traceability, and confidence. Support quality climate projects and reduce your carbon footprint.',
        'index.buy_credits': 'BUY CREDITS',

        # Index Page - Secondary Nav
        'index.nav.how_helping': 'How are you helping',
        'index.nav.who_benefit': 'Who can benefit',
        'index.nav.certificate_blockchain': 'Your certificate and blockchain',
        'index.nav.platform_attributes': 'Platform attributes',
        'index.nav.faq': 'FAQ',

        # Index Page - What buyers are supporting
        'index.how_helping_label': '[HOW ARE YOU HELPING]',
        'index.what_buyers_supporting': 'What buyers are supporting',
        'index.climate_action': 'Climate Action',
        'index.climate_action_desc': 'Projects like avoiding deforestation and methane capture reduce greenhouse gas emissions while preserving vital ecosystems.',
        'index.community_empowerment': 'Community Empowerment',
        'index.community_empowerment_desc': 'Many of our projects directly benefit local communities by providing sustainable livelihoods, improving education access, and building climate resilience.',
        'index.biodiversity_restoration': 'Biodiversity Restoration',
        'index.biodiversity_restoration_desc': 'From replanting native forests to restoring prairie habitats, our offsets contribute to the protection of endangered species and critical ecosystems.',

        # Index Page - Who can benefit
        'index.tailored_for_you': '[TAILORED FOR YOU]',
        'index.who_can_benefit': 'Who can benefit from our platform',
        'index.who_can_benefit_desc': 'Our team brings scientific rigour, operational understanding, and real-world systems experience to every project, so you can buy with clarity and confidence.',
        'index.individuals': 'Individuals',
        'index.individuals_desc': 'Take control of your personal climate impact by choosing from certified carbon projects that drive real-world change.',
        'index.businesses': 'Businesses',
        'index.businesses_desc': 'Empower your company to meet sustainability goals and reach net-zero emissions through certified, traceable carbon credits.',
        'index.project_partners': 'Project partners',
        'index.project_partners_desc': "If you have a project that helps create a greener footprint, from reforestation to sustainable agriculture, we'd love to hear from you. Share your vision, and together we'll help turn it into a certified, impactful carbon project.",
        'index.invest_nature': 'INVEST IN NATURE',
        'index.help_brand': 'HELP YOUR BRAND REDUCE EMISSIONS',
        'index.introduce_project': 'INTRODUCE YOUR CARBON PROJECT',

        # Index Page - Certificate
        'index.your_certificate': '[YOUR CERTIFICATE]',
        'index.certificate_title': 'A personal certificate when you buy a tree',
        'index.certificate_desc': 'Purchasing a tree from ACRI grants you a printable certificate that confirms your ownership. This certificate includes your name and the number of trees that you own. You can download the certificates from your account, in the Portfolio section.',
        'index.create_collection': 'Create your personal tree collection',
        'index.create_collection_desc': 'By purchasing a variety of species, and trees from different locations you can create your very own personal portfolio of trees. All visible on your account!',
        'index.gift_tree': 'Gift a tree, share the growth',
        'index.gift_tree_desc': 'Purchase new trees as thoughtful gifts, or share trees from your own collection with someone special.',
        'index.track_impact': 'Track your environmental impact',
        'index.track_impact_desc': "See the real returns of your contribution. Your account displays the total tonnes of CO₂ your trees are expected to offset, turning your collection into a clear measure of positive climate impact.",

        # Index Page - Blockchain
        'index.using_blockchain': '[USING BLOCKCHAIN]',
        'index.blockchain_title': 'Verified by Blockchain, trusted by everyone',
        'index.blockchain_desc': "Our carbon credit marketplace integrates blockchain to ensure security and authenticity at every step. It turns climate action into something verifiable. Once a tonne of CO₂ is offset, it's permanently recorded with no duplicates, no uncertainty.",
        'index.total_traceability': 'Total traceability for every carbon transaction',
        'index.total_traceability_desc': 'Track every carbon credit from issuance to retirement, providing complete visibility, transparency, and confidence in every transaction across the entire lifecycle.',
        'index.strengthened_trust': 'Strengthened trust for both individuals and brands',
        'index.strengthened_trust_desc': 'Ensure every carbon credit is securely recorded and verifiable, providing confidence and reliability for buyers and project developers throughout the transaction process.',
        'index.transparent_alignment': 'Transparent alignment with global sustainability standards',
        'index.transparent_alignment_desc': 'Each carbon credit is fully verified against recognized international standards, ensuring your investment supports real, measurable, and credible climate impact.',

        # Index Page - Platform Attributes
        'index.platform_attributes': '[PLATFORM ATTRIBUTES]',
        'index.confidence_title': 'Have confidence in your climate action',
        'index.confidence_desc': "Today's climate leaders need access to data, expert advice, and above all, carbon credit inventory at prices that fit their sustainability strategies.",
        'index.scientific_rigour': 'Scientific rigour',
        'index.scientific_rigour_desc': 'All credits are a guaranteed tonne of carbon removal or avoidance, verified through public models, based on primary field data and compliant with ISO 14064-2.',
        'index.field_engineering': 'Field engineering expertise',
        'index.verification_transparency': 'Verification and transparency',

        # Index Page - FAQ
        'index.faq_label': '[FAQ]',
        'index.faq_title': "We're passionate about fighting climate change in a tangible way",
        'index.faq_desc': "Today's climate leaders need access to data, expert advice, and above all, carbon credit inventory at prices that fit their sustainability strategies.",
        'index.faq_q1': 'Can I propose a project or partnership idea?',
        'index.faq_a1': "Yes, absolutely! We welcome project proposals and partnership ideas from individuals, organizations, and businesses. If you have a project that contributes to carbon reduction, reforestation, or sustainable development, please reach out to us through our contact form or email. Our team will review your proposal and get back to you within 5-7 business days.",
        'index.faq_q2': "How can I trust that my carbon credits aren't contributing to greenwashing?",
        'index.faq_a2': 'All our carbon credits are verified through internationally recognized standards and recorded on the blockchain for complete transparency. Each credit is traceable from issuance to retirement, ensuring no double-counting. We work only with certified projects that undergo rigorous third-party auditing, and you can access detailed documentation for every project in your portfolio.',
        'index.faq_q3': 'What types of carbon credit projects are available?',
        'index.faq_a3': 'We offer a diverse portfolio of carbon credit projects including: reforestation and afforestation initiatives, avoided deforestation (REDD+), renewable energy projects, methane capture from landfills and agriculture, sustainable agriculture practices, and community-based conservation programs. Each project type has different characteristics and co-benefits, allowing you to choose projects that align with your values.',

        # About Us Page - Secondary Nav
        'about.nav.our_partners': 'Our partners',
        'about.nav.impact': 'Impact',
        'about.nav.mission': 'Mission',
        'about.nav.faq': 'FAQ',

        # About Us Page - Hero
        'about.hero_title_1': 'Creating balance in a',
        'about.hero_title_2': 'changing world built on',
        'about.hero_title_highlight': 'responsibility',
        'about.hero_description': "We believe progress is built through purpose. Since 2015, we've united thousands of volunteers, organizations, and communities under one goal: to grow a more responsible Romania, where every action contributes to a sustainable future.",
        'about.get_started': 'GET STARTED',

        # About Us Page - Recognized By
        'about.recognized_by': 'Recognized by',

        # About Us Page - Our Impact
        'about.our_impact_label': '[OUR IMPACT]',
        'about.our_impact_title_1': 'Field expertise meets',
        'about.our_impact_title_2': 'scientific integrity',
        'about.our_impact_description': 'Our professional team brings scientific rigour, operational understanding, and real-world systems experience to every project, so you can buy with clarity and confidence.',
        'about.stat_co2_value': '10k+',
        'about.stat_co2_label_1': 'tonnes of CO',
        'about.stat_co2_label_2': 'emissions offset',
        'about.stat_projects_value': '140',
        'about.stat_projects_label': 'verified projects',
        'about.stat_trees_value': '350.000+',
        'about.stat_trees_label_1': 'trees planted and/or',
        'about.stat_trees_label_2': 'sustainably managed',

        # About Us Page - Our Mission
        'about.our_mission_label': '[OUR MISSION]',
        'about.our_mission_title_1': 'Restore nature & solve',
        'about.our_mission_title_2': 'climate change',
        'about.our_mission_description': 'Born from a shared belief that civic involvement can transform a nation, Crestem Romania Impreuna is a non-profit organization dedicated to building stronger, more conscious communities.',
        'about.who_we_are': 'Who we are',
        'about.who_we_are_desc': 'Born from a shared belief that civic involvement can transform a nation, Crestem Romania Impreuna is a non-profit organization dedicated to building stronger, more conscious communities.',
        'about.what_we_do': 'What We Do',
        'about.what_we_do_desc': 'We act at the intersection of social responsibility, environmental protection, and education, empowering individuals and partners to create real change through collective action.',
        'about.what_we_stand_for': 'What We Stand For',
        'about.what_we_stand_for_desc': 'Progress begins where people, ideas, and purpose align. Our mission is to create lasting change by connecting awareness with action and turning commitment into measurable impact.',

        # About Us Page - Core Values
        'about.core_values_title_1': 'Our work is guided by',
        'about.core_values_title_2': '3 essential values',
        'about.core_values': 'CORE VALUES',
        'about.value_social': 'SOCIAL INVOLVEMENT',
        'about.value_responsibility': 'RESPONSIBILITY',
        'about.value_integrity': 'INTEGRITY',

        # About Us Page - FAQ
        'about.faq_label': '[ABOUT US]',
        'about.faq_title_1': "We're passionate about fighting",
        'about.faq_title_2': 'climate change in a',
        'about.faq_title_3': 'tangible way',
        'about.faq_description': "Good questions lead to meaningful understanding. Discover what defines our organization and the principles we stand by. If you have more curiosities, reach out! Our team is always happy to share more about our work and the impact we create.",
        'about.faq_q1': 'What makes us different?',
        'about.faq_a1': 'Our commitment to transparency, scientific rigor, and community-driven impact sets us apart. We combine deep environmental expertise with grassroots engagement to deliver measurable, verifiable results that you can trust.',
        'about.faq_q2': 'What inspires our work?',
        'about.faq_a2': "We're inspired by the belief that every individual action contributes to collective change. The dedication of our volunteers, the trust of our partners, and the visible impact on Romania's landscapes drive us forward every day.",
        'about.faq_q3': 'How do we choose our projects?',
        'about.faq_a3': 'We select projects based on their environmental impact potential, community benefit, and scientific validity. Each project undergoes rigorous evaluation to ensure it meets international standards for carbon offsetting and sustainable development.',

        # Get in Touch Page - Hero
        'contact.title': 'Get in touch',
        'contact.description': 'Buy verified carbon credits with measurable impact, powered by AI and secured by blockchain for transparent, trusted climate action.',
        'contact.how_help': 'How can we help you?',
        'contact.tab_invest': 'Invest in nature',
        'contact.tab_brand': 'Help your brand reduce emissions',
        'contact.tab_project': 'Introduce your carbon project',

        # Get in Touch Page - Form 1: Invest in nature
        'contact.invest_title': 'Invest in nature',
        'contact.invest_subtitle': 'For individuals seeking to purchase verified carbon credits',
        'contact.form_first_name': 'First name*',
        'contact.form_last_name': 'Last name*',
        'contact.form_email': 'Email*',
        'contact.form_work_email': 'Work email*',
        'contact.form_phone': 'Phone number',
        'contact.form_subject': 'Subject*',
        'contact.form_message': "If you'd like to share any additional details, please include them here*",
        'contact.consent_communications': 'I consent to receiving communications from ACRI regarding my request*',
        'contact.consent_data': 'I authorize ACRI to retain and process my personal data*',
        'contact.privacy_notice': "By continuing, you accept ACRI's",
        'contact.privacy_policy': 'Privacy Policy',
        'contact.submit': 'Submit',

        # Get in Touch Page - Form 1 Questions
        'contact.goal_question': "What's your main goal with carbon credits?",
        'contact.goal_personal': 'Personal carbon offset',
        'contact.goal_nature': 'Supporting nature & biodiversity',
        'contact.goal_sustainable': 'Sustainable lifestyle choice',
        'contact.projects_question': 'What type of projects inspire you most?',
        'contact.projects_forest': 'Forest conservation & reforestation',
        'contact.projects_agriculture': 'Soil and agricultural restoration',
        'contact.matters_question': 'What matters most to you when choosing credits?',
        'contact.matters_verified': 'Verified impact',
        'contact.matters_transparency': 'Transparency',
        'contact.matters_community': 'Local community benefit',

        # Get in Touch Page - Form 2: Help your brand
        'contact.brand_title': 'Help your brand reduce emissions',
        'contact.brand_subtitle': 'For companies and organizations looking to offset',
        'contact.form_company': 'Company name*',
        'contact.company_goal_question': "What's your company's main sustainability goal?",
        'contact.company_goal_neutrality': 'Achieve carbon neutrality',
        'contact.company_goal_green': 'Support certified green projects',
        'contact.company_goal_engage': 'Engage customers in climate action',
        'contact.timeline_question': 'When do you plan to initiate your next carbon offset purchase?',
        'contact.timeline_3months': 'Within 3 months',
        'contact.timeline_this_year': 'Later this year',
        'contact.timeline_exploring': 'Still exploring options',

        # Get in Touch Page - Form 3: Introduce your project
        'contact.project_title': 'Introduce your carbon project',
        'contact.project_subtitle': 'For project developers or organizations offering carbon credits',
        'contact.form_county': 'What county is the project located in?*',
        'contact.stage_question': 'What stage is your project currently in?',
        'contact.stage_concept': 'Concept / planning',
        'contact.stage_development': 'Under development',
        'contact.stage_ready': 'Ready to be verified and issuing credits',
        'contact.type_question': 'What type of project are you running?',
        'contact.type_reforestation': 'Reforestation or forest conservation',
        'contact.type_agriculture': 'Agriculture or soil carbon',
        'contact.type_other': 'Other',

        # Methodology Pages - Common
        'methodology.romania': 'Romania',
        'methodology.about': 'About',
        'methodology.sdg_title': 'Sustainable Development Goals',
        'methodology.projects_using': 'Projects using this methodology',
        'methodology.projects': 'projects',
        'methodology.buy_from': 'Buy from',
        'methodology.available_credits': 'Overall available credits',
        'methodology.forecasted_delivery': 'Overall forecasted delivery',

        # Forest Revitalization Page
        'forest.title': 'Forest Revitalization',
        'forest.about_p1': "A.C.R.I. strengthens Romania's forest landscapes through long-term revitalization efforts that focus on restoring degraded areas and expanding native woodland cover. By planting trees for carbon credit generation, we help rebuild ecosystems, stabilize vulnerable soils, and support the return of biodiversity. Beyond carbon sequestration, our reforestation efforts contribute to healthier air, improved quality of life, and the recovery of ecological balance.",
        'forest.about_p2': "Through our own project, Plantează în Romania, we plant new trees and care for them throughout the year, ensuring strong survival rates and long-term ecological resilience. Each tree planted becomes part of a larger, measurable commitment to a sustainable future and to strengthening Romania's natural heritage.",

        # Regenerative Agriculture Page
        'agriculture.title': 'Regenerative Agriculture',
        'agriculture.about_p1': 'A.C.R.I. promotes regenerative agriculture practices that restore soil health and capture carbon naturally. We work with farmers who use no-till methods to protect the land, increase soil biodiversity, and reduce emissions. Through these projects, we generate high-quality carbon credits that support both climate action and sustainable farming.',
        'agriculture.about_p2': 'By collaborating closely with local communities, A.C.R.I. helps create long-term agricultural systems that are resilient, productive, and economically stable. Each project contributes to a broader shift toward farming methods that work with natural processes, offering measurable environmental benefits while supporting farmers in adapting to a changing climate.',

        # SDG Descriptions - SDG 3
        'sdg.3.title': 'ENSURE HEALTHY LIVES AND PROMOTE WELL-BEING FOR ALL AT ALL AGES',
        'sdg.3.description': 'A.C.R.I. supports SDG 3 by advancing initiatives in Romania that improve environmental and community well-being. Through large-scale tree planting and regenerative no-till agriculture, we help enhance air quality, protect water resources, and foster healthier soils. These nature-based practices reduce environmental risks and support healthier lives for people of all ages.',

        # SDG Descriptions - SDG 11
        'sdg.11.title': 'MAKE CITIES AND HUMAN SETTLEMENTS INCLUSIVE, SAFE, RESILIENT AND SUSTAINABLE',
        'sdg.11.description': 'A.C.R.I. contributes to SDG 11 by supporting land-use practices in Romania that strengthen the resilience of local communities. Through forest renewal projects and regenerative agricultural landscapes, we help create cleaner, safer, and more stable environments around rural settlements. These efforts reduce pressures on nearby ecosystems, promote sustainable resource use, and support communities in building a more balanced relationship with the land they depend on.',

        # SDG Descriptions - SDG 13
        'sdg.13.title': 'TAKE URGENT ACTION TO COMBAT CLIMATE CHANGE AND ITS IMPACTS',
        'sdg.13.description_forest': 'A.C.R.I. contributes to SDG 13 by actively sequestering carbon through reforestation and regenerative agriculture projects across Romania. Our initiatives directly combat climate change by capturing CO2 from the atmosphere, reducing greenhouse gas concentrations, and building climate-resilient ecosystems that can adapt to changing environmental conditions.',
        'sdg.13.description_agriculture': 'A.C.R.I. contributes to SDG 13 by actively sequestering carbon through regenerative agriculture and no-till farming practices across Romania. Our initiatives directly combat climate change by capturing CO2 in healthy soils, reducing greenhouse gas emissions from conventional farming, and building climate-resilient agricultural systems that can adapt to changing environmental conditions.',

        # SDG Descriptions - SDG 15
        'sdg.15.title': 'PROTECT, RESTORE AND PROMOTE SUSTAINABLE USE OF TERRESTRIAL ECOSYSTEMS',
        'sdg.15.description_forest': "A.C.R.I. contributes to SDG 15 by restoring degraded forest landscapes and promoting biodiversity across Romania. Our reforestation efforts help rebuild natural habitats, protect endangered species, and ensure the sustainable management of terrestrial ecosystems for future generations.",
        'sdg.15.description_agriculture': 'A.C.R.I. contributes to SDG 15 by promoting regenerative agriculture practices that restore soil health and protect terrestrial ecosystems across Romania. Our no-till farming methods help rebuild natural soil biodiversity, prevent erosion, and ensure the sustainable management of agricultural land for future generations.',

        # Project Details Page
        'project.details': 'Details',
        'project.issued_credits': 'Issued credits',
        'project.buy_now': 'Buy now',
        'project.available_credits': 'Available credits',
        'project.estimated_deliveries': 'Estimated deliveries',
        'project.general_info': 'General information',
        'project.status': 'Status',
        'project.project_id': 'Project ID',
        'project.methodology': 'Methodology',
        'project.validation': 'Validation & verification',
        'project.documents': 'Documents',
        'project.history': 'Project history',
        'project.previous_step': 'previous step',
        'project.next_step': 'next step',
        'project.timeline.registration': 'Project registration',
        'project.timeline.validation': 'Validation complete',
        'project.timeline.verification': 'Verification complete',
        'project.timeline.credits_issued': 'Credits issued',
        'project.timeline.credits_retired': 'Credits retired',

        # Adopt Tree Page
        'adopt_tree.page_title': 'Adopt a Tree - Plant in Romania',
        'adopt_tree.nav_about': 'About the project',
        'adopt_tree.nav_community': 'Community',
        'adopt_tree.nav_steps': 'Process',
        'adopt_tree.nav_sdg': 'SDG Goals',
        'adopt_tree.nav_faq': 'FAQ',
        'adopt_tree.hero_title_1': 'Plant the idea of a',
        'adopt_tree.hero_title_2': 'greener future,',
        'adopt_tree.hero_title_3': 'adopting a tree',
        'adopt_tree.hero_description': 'Each tree connects the land, air and people in a living ecosystem. Forests become refuges for fauna and flora, places where nature breathes with us. By adopting a tree, you contribute to building stories where nature and people coexist.',
        'adopt_tree.cta_adopt': 'ADOPT A TREE',
        'adopt_tree.about_label': '[ABOUT THE PROJECT]',
        'adopt_tree.about_title_1': 'Plantează în România',
        'adopt_tree.about_title_2': 'Building a greener future',
        'adopt_tree.about_p1': 'Plantează în România is a project dedicated to nature, which brings together people to protect the environment and ecosystems. It actively involves them in planting and actions to restore degraded territories, contributing to strengthening solutions, creating new forests and protecting biodiversity. Through volunteering and local involvement, each tree planted helps the regeneration of nature and the consolidation of local ecosystems.',
        'adopt_tree.about_p2': 'Adopting a tree allows you to directly support Planting in Romania, choosing the project and the number of trees you want to adopt. Contribute to tree planting and care, forest protection, soil and biodiversity, and promote biodiversification. After adoption, you receive a personalized annual diploma certifying the number of trees adopted and the projects you support.',
        'adopt_tree.trees_planted_label': 'Trees planted through the program',
        'adopt_tree.trees_unit': 'trees',
        'adopt_tree.adopt_now_label': 'Make a difference today',
        'adopt_tree.adopt_now_cta': 'Adopt now',
        'adopt_tree.co2_label': 'CO₂ captured annually',
        'adopt_tree.oxygen_label': 'Oxygen produced annually',
        'adopt_tree.per_tree': 'tree',
        'adopt_tree.steps_description': 'Through a simple and transparent process, you can support reforestation and ecological restoration in Romania. Each step brings you closer to making a real difference.',
        'adopt_tree.community_label': '[BE PART OF OUR COMMUNITY]',
        'adopt_tree.community_title': 'Join a movement that rebuilds natural balance',
        'adopt_tree.benefit_1_title': 'Supports environmental projects with social impact',
        'adopt_tree.benefit_1_desc': 'Your involvement in our projects means more than just planting trees. They are also targeted for meeting local real needs, protecting biodiversity and creating better and safer communities for people.',
        'adopt_tree.benefit_2_title': 'Builds ecological education',
        'adopt_tree.benefit_2_desc': 'By participating in planting courses and volunteer activities in forests, you contribute to forming a real relationship between people and nature. Ecological education transforms responsible people and teaches them to be caring about the environment.',
        'adopt_tree.benefit_3_title': 'Supports nature regeneration',
        'adopt_tree.benefit_3_desc': 'From planting new trees to caring for existing ones, your actions help restore the natural balance in the long term. Each tree planted is an investment in the future that becomes older and healthier, while nature and communities grow together.',
        'adopt_tree.steps_label': '[PROCESS STEPS]',
        'adopt_tree.steps_title': 'The journey of adopting a tree',
        'adopt_tree.step_1_title': 'DECIDE WHERE TO GET INVOLVED',
        'adopt_tree.step_1_desc': 'Select the reforestation project and the number of trees you want to adopt. Depending on location and impact, choose what you prefer.',
        'adopt_tree.step_2_title': 'CONFIRM YOUR CONTRIBUTION',
        'adopt_tree.step_2_desc': 'You will have the total amount automatically calculated per tree, per year, and then complete online payment, quickly and safely, via PayPal or bank card.',
        'adopt_tree.step_3_title': 'RECEIVE RECOGNITION',
        'adopt_tree.step_3_desc': 'After payment confirmation, you will generate a personalized annual diploma certifying the number of trees adopted and the projects you support.',
        'adopt_tree.sdg_label': '[OBJECTIVES WE PROMOTE]',
        'adopt_tree.sdg_title': 'Sustainable development objectives',
        'adopt_tree.sdg_description': 'The Sustainable Development Goals (SDGs) are global goals established to create a more balanced and sustainable world. Through our reforestation projects we directly support sustainable cities and communities (SDG 11), climate action (SDG 13) and life on land (SDG 15), transforming each adopted tree into a visible impact on the environment and communities in Romania.',
        'adopt_tree.sdg_tab_1': 'SDG 11 - Cities and communities',
        'adopt_tree.sdg_tab_2': 'SDG 13 - Climate action',
        'adopt_tree.sdg_tab_3': 'SDG 15 - Life on land',
        'adopt_tree.sdg_11_title': 'Sustainable Cities and Communities',
        'adopt_tree.sdg_11_desc': 'Promote inclusive, safe, resilient and sustainable cities. In which people live in harmony with nature and the infrastructure supports the well-being of the community.',
        'adopt_tree.sdg_13_title': 'Climate Action',
        'adopt_tree.sdg_13_desc': 'Take urgent action to combat climate change and its impacts through emission reduction, adaptation and climate resilience building.',
        'adopt_tree.sdg_15_title': 'Life on Land',
        'adopt_tree.sdg_15_desc': 'Protect, restore and promote sustainable use of terrestrial ecosystems, sustainably manage forests, combat desertification, halt and reverse land degradation and halt biodiversity loss.',
        'adopt_tree.faq_label': '[FAQ]',
        'adopt_tree.faq_title': 'We offer continuity to a landscape worthy of our reputation',
        'adopt_tree.faq_description': 'For any questions or additional information about the association and the projects on which we work, we invite you with pleasure to contact us using the button below.',
        'adopt_tree.faq_q1': 'What does the Creștem România Împreună Association represent?',
        'adopt_tree.faq_a1': 'Creștem România Împreună is a non-profit association dedicated to environmental protection and sustainable development in Romania. We focus on reforestation projects, ecological education and community involvement.',
        'adopt_tree.faq_q2': 'How can I get the diploma for involvement?',
        'adopt_tree.faq_a2': 'After completing your contribution, you will automatically receive a personalized digital diploma by email. You can download and print it from your account in the Portfolio section.',
        'adopt_tree.faq_q3': 'Can I participate in other projects within the Plantează în România framework?',
        'adopt_tree.faq_a3': 'Yes! We have multiple ongoing projects and we always welcome new volunteers. Check our projects page or contact us to find out about upcoming opportunities.',
    },
    'ro': {
        # Navigation
        'nav.overview': 'Prezentare',
        'nav.carbon_portfolio': 'Portofoliu Carbon',
        'nav.about_us': 'Despre Noi',
        'nav.get_in_touch': 'Contact',
        'nav.login': 'Autentificare',
        'nav.create_account': 'Creare Cont',
        'nav.logout': 'Deconectare',
        'nav.projects_development': 'Proiecte în dezvoltare',
        'nav.portfolio': 'Portofoliu',
        'nav.checkout': 'Finalizare',

        # Dashboard
        'dashboard.help_numbers': '[AJUTORUL ÎN CIFRE]',
        'dashboard.certified_impact': 'Impact climatic certificat',
        'dashboard.impact_description': 'Rezultatele noastre de mediu verificate se bazează pe metrici transparente, fundamentate științific, care demonstrează impactul real al proiectelor noastre. De la carbonul captat prin agricultură regenerativă până la emisiile reduse prin păduri revitalizate, fiecare cifră reflectă progres măsurabil către o planetă mai sustenabilă și mai rezilientă.',
        'dashboard.projects_led': 'Proiecte conduse de noi',
        'dashboard.measured_outcomes': 'Rezultate CO₂ măsurate',
        'dashboard.projects': 'proiecte',
        'dashboard.measured': 'tCO2eq măsurat',
        'dashboard.project_id': 'ID Proiect',
        'dashboard.project_name': 'Nume proiect',
        'dashboard.methodology': 'Metodologie',
        'dashboard.status': 'Status',
        'dashboard.search': 'Căutare',
        'dashboard.forest_revitalization': 'Revitalizare Forestieră',
        'dashboard.regenerative_agriculture': 'Agricultură Regenerativă',
        'dashboard.latest': 'Cele mai recente',
        'dashboard.earliest': 'Cele mai vechi',
        'dashboard.alphabetical_az': 'Alfabetic A-Z',
        'dashboard.alphabetical_za': 'Alfabetic Z-A',
        'dashboard.in_pending': 'În așteptare',
        'dashboard.no_projects': 'Nu există proiecte',
        'dashboard.page_size': 'Mărime pagină',

        # Status
        'status.validated': 'Validat',
        'status.pending': 'În așteptare',
        'status.credited': 'Creditat',
        'status.cancelled': 'Anulat',
        'status.retired': 'Retras',

        # Portfolio
        'portfolio.account_created': 'Cont creat',
        'portfolio.total_co2_offset': 'Total Emisii Carbon Compensate',
        'portfolio.tonnes_co2': 'tone CO₂',
        'portfolio.credits': 'credite',
        'portfolio.order_history': 'Istoric comenzi',
        'portfolio.explore_collection': '[EXPLOREAZĂ COLECȚIA TA DE CREDITE CARBON]',
        'portfolio.order_id': 'ID Comandă',
        'portfolio.transaction_id': 'ID Tranzacție',
        'portfolio.carbon_credits_num': 'Număr Credite Carbon',
        'portfolio.order_total': 'Total Comandă',
        'portfolio.quantity': 'Cantitate',
        'portfolio.amount': 'Sumă',
        'portfolio.no_orders': 'Nu există comenzi',
        'portfolio.order_details': 'Detalii comandă',
        'portfolio.number_credits': 'Număr de Credite',
        'portfolio.credit_price': 'Preț Credit',
        'portfolio.estimated_offset': 'Compensare Carbon Estimată',
        'portfolio.co_benefits': 'Co-Beneficii',
        'portfolio.attachments': 'Atașamente',
        'portfolio.download': 'Descarcă',
        'portfolio.payment_method': 'Metodă de plată',
        'portfolio.credit_debit_card': 'Card de credit sau debit',
        'portfolio.one_time_contribution': 'Contribuție Climatică Unică',

        # Checkout
        'checkout.support_climate': '[SUSȚINE ACȚIUNEA CLIMATICĂ ASTĂZI]',
        'checkout.title': 'Finalizare comandă',
        'checkout.step1': 'Completează amprenta ta anuală',
        'checkout.step1_desc': '1 credit carbon = 1 tonă metrică de CO2 echivalent (tCO2e)',
        'checkout.step2': 'Cât de frecvent dorești să faci o contribuție?',
        'checkout.step3': 'În ce acțiune vrei să te implici?',
        'checkout.annual_footprint': 'Amprenta anuală (tCO2)',
        'checkout.total_contribution': 'Contribuție totală (EUR)',
        'checkout.one_time_payment': 'Plată unică',
        'checkout.monthly': 'Lunar',
        'checkout.cost_per_tonne': 'Cost pe tonă',
        'checkout.forest_desc_1': 'Restaurează și extinde pădurile României, susținând biodiversitatea și sănătatea ecosistemului.',
        'checkout.forest_desc_2': 'Plantează copaci pentru captarea carbonului pe termen lung, stabilizând solurile și îmbunătățind calitatea aerului.',
        'checkout.forest_desc_3': 'Asigură impact de durată prin îngrijire continuă și eforturi măsurabile de reîmpădurire.',
        'checkout.agriculture_desc_1': 'Construiește sisteme agricole reziliente, productive și sustenabile în colaborare cu comunitățile locale.',
        'checkout.agriculture_desc_2': 'Restaurează sănătatea solului, crește biodiversitatea și captează carbon natural prin practici regenerative.',
        'checkout.agriculture_desc_3': 'Generează beneficii de mediu măsurabile și sprijină fermierii în adaptarea la schimbările climatice.',
        'checkout.offset_tonnes': 'Compensează',
        'checkout.tonnes_carbon': 'tone de carbon pentru',
        'checkout.credits_from': 'credite de la',
        'checkout.certificate_note': 'După finalizare, vei primi un certificat printabil și acces la portofoliu pentru a-ți gestiona contribuția.',
        'checkout.account_data': 'Date cont',
        'checkout.payment_method': 'Metodă de plată',
        'checkout.credit_debit_card': 'Card de credit sau debit',
        'checkout.name_on_card': 'Nume pe card',
        'checkout.card_number': 'Număr card',
        'checkout.expiration_date': 'Data expirării (LL/AA)',
        'checkout.cvv': 'CVV',
        'checkout.summary': 'Sumar',
        'checkout.one_time_contribution': 'Contribuție Climatică Unică',
        'checkout.carbon_credits': 'Credite Carbon',
        'checkout.discount': 'Reducere',
        'checkout.subtotal': 'Subtotal',
        'checkout.tax': 'Taxă',
        'checkout.order_total': 'Total comandă',
        'checkout.confirm_payment': 'Confirmă plata',
        'checkout.discount_code': 'Cod reducere',
        'checkout.apply': 'Aplică',
        'checkout.discount_success': 'Cod de reducere aplicat cu succes!',

        # Footer
        'footer.contact': 'contact',
        'footer.address': 'adresă',
        'footer.social': 'social',
        'footer.address_text': 'Str. Ciucaș Nr. 54, Săcele,<br>Jud. Brașov, România',
        'footer.privacy_policy': 'Politica de Confidențialitate',
        'footer.terms_conditions': 'Termeni și Condiții',

        # Common
        'common.page': 'Pagina',
        'common.of': 'din',
        'common.to': 'la',
        'common.buy_now': 'Cumpără',
        'common.learn_more': 'Află Mai Multe',

        # Index Page - Hero
        'index.hero_title': 'Moneda care deține cheia pentru',
        'index.hero_title_highlight': 'un viitor mai curat',
        'index.hero_description': 'Achiziționează credite carbon verificate care oferă un impact real și măsurabil. Fiecare credit este înregistrat securizat pe blockchain, asigurând transparență completă, trasabilitate și încredere. Susține proiecte climatice de calitate și reduce-ți amprenta de carbon.',
        'index.buy_credits': 'CUMPĂRĂ CREDITE',

        # Index Page - Secondary Nav
        'index.nav.how_helping': 'Cum ajuți',
        'index.nav.who_benefit': 'Cine beneficiază',
        'index.nav.certificate_blockchain': 'Certificatul tău și blockchain',
        'index.nav.platform_attributes': 'Atributele platformei',
        'index.nav.faq': 'Întrebări frecvente',

        # Index Page - What buyers are supporting
        'index.how_helping_label': '[CUM AJUȚI]',
        'index.what_buyers_supporting': 'Ce susțin cumpărătorii',
        'index.climate_action': 'Acțiune Climatică',
        'index.climate_action_desc': 'Proiecte precum evitarea defrișărilor și captarea metanului reduc emisiile de gaze cu efect de seră, protejând în același timp ecosisteme vitale.',
        'index.community_empowerment': 'Împuternicirea Comunităților',
        'index.community_empowerment_desc': 'Multe dintre proiectele noastre beneficiază direct comunitățile locale, oferind mijloace de trai sustenabile, îmbunătățind accesul la educație și construind reziliență climatică.',
        'index.biodiversity_restoration': 'Restaurarea Biodiversității',
        'index.biodiversity_restoration_desc': 'De la replantarea pădurilor native până la restaurarea habitatelor de prerie, compensările noastre contribuie la protejarea speciilor pe cale de dispariție și a ecosistemelor critice.',

        # Index Page - Who can benefit
        'index.tailored_for_you': '[ADAPTAT PENTRU TINE]',
        'index.who_can_benefit': 'Cine poate beneficia de platforma noastră',
        'index.who_can_benefit_desc': 'Echipa noastră aduce rigoare științifică, înțelegere operațională și experiență în sisteme reale fiecărui proiect, astfel încât să poți cumpăra cu claritate și încredere.',
        'index.individuals': 'Persoane fizice',
        'index.individuals_desc': 'Preia controlul asupra impactului tău climatic personal alegând din proiecte carbon certificate care generează schimbări reale.',
        'index.businesses': 'Companii',
        'index.businesses_desc': 'Împuternicește-ți compania să atingă obiectivele de sustenabilitate și să ajungă la emisii net-zero prin credite carbon certificate și trasabile.',
        'index.project_partners': 'Parteneri de proiect',
        'index.project_partners_desc': 'Dacă ai un proiect care ajută la crearea unei amprente mai verzi, de la reîmpădurire până la agricultură sustenabilă, ne-ar plăcea să auzim de la tine. Împărtășește-ne viziunea ta și împreună o vom transforma într-un proiect carbon certificat și cu impact.',
        'index.invest_nature': 'INVESTEȘTE ÎN NATURĂ',
        'index.help_brand': 'AJUTĂ-ȚI BRANDUL SĂ REDUCĂ EMISIILE',
        'index.introduce_project': 'PREZINTĂ PROIECTUL TĂU CARBON',

        # Index Page - Certificate
        'index.your_certificate': '[CERTIFICATUL TĂU]',
        'index.certificate_title': 'Un certificat personal când cumperi un copac',
        'index.certificate_desc': 'Achiziționarea unui copac de la ACRI îți acordă un certificat printabil care confirmă proprietatea ta. Acest certificat include numele tău și numărul de copaci pe care îi deții. Poți descărca certificatele din contul tău, în secțiunea Portofoliu.',
        'index.create_collection': 'Creează-ți propria colecție de copaci',
        'index.create_collection_desc': 'Cumpărând o varietate de specii și copaci din diferite locații, poți crea propriul portofoliu personal de copaci. Toate vizibile în contul tău!',
        'index.gift_tree': 'Dăruiește un copac, împărtășește creșterea',
        'index.gift_tree_desc': 'Cumpără copaci noi ca daruri atente sau împărtășește copaci din propria colecție cu cineva special.',
        'index.track_impact': 'Urmărește-ți impactul asupra mediului',
        'index.track_impact_desc': 'Vezi randamentele reale ale contribuției tale. Contul tău afișează totalul tonelor de CO₂ pe care copacii tăi se așteaptă să le compenseze, transformând colecția ta într-o măsură clară a impactului climatic pozitiv.',

        # Index Page - Blockchain
        'index.using_blockchain': '[FOLOSIND BLOCKCHAIN]',
        'index.blockchain_title': 'Verificat prin Blockchain, de încredere pentru toți',
        'index.blockchain_desc': 'Piața noastră de credite carbon integrează blockchain pentru a asigura securitate și autenticitate la fiecare pas. Transformă acțiunea climatică în ceva verificabil. Odată ce o tonă de CO₂ este compensată, este înregistrată permanent, fără duplicate, fără incertitudine.',
        'index.total_traceability': 'Trasabilitate totală pentru fiecare tranzacție carbon',
        'index.total_traceability_desc': 'Urmărește fiecare credit carbon de la emitere până la retragere, oferind vizibilitate completă, transparență și încredere în fiecare tranzacție de-a lungul întregului ciclu de viață.',
        'index.strengthened_trust': 'Încredere consolidată atât pentru persoane fizice, cât și pentru branduri',
        'index.strengthened_trust_desc': 'Asigură-te că fiecare credit carbon este înregistrat securizat și verificabil, oferind încredere și fiabilitate cumpărătorilor și dezvoltatorilor de proiecte pe tot parcursul procesului de tranzacționare.',
        'index.transparent_alignment': 'Aliniere transparentă cu standardele globale de sustenabilitate',
        'index.transparent_alignment_desc': 'Fiecare credit carbon este pe deplin verificat conform standardelor internaționale recunoscute, asigurând că investiția ta susține un impact climatic real, măsurabil și credibil.',

        # Index Page - Platform Attributes
        'index.platform_attributes': '[ATRIBUTELE PLATFORMEI]',
        'index.confidence_title': 'Ai încredere în acțiunea ta climatică',
        'index.confidence_desc': 'Liderii climatici de astăzi au nevoie de acces la date, sfaturi de specialitate și, mai presus de toate, inventar de credite carbon la prețuri care se potrivesc strategiilor lor de sustenabilitate.',
        'index.scientific_rigour': 'Rigoare științifică',
        'index.scientific_rigour_desc': 'Toate creditele sunt o tonă garantată de eliminare sau evitare a carbonului, verificată prin modele publice, bazată pe date de teren primare și conformă cu ISO 14064-2.',
        'index.field_engineering': 'Expertiză în inginerie de teren',
        'index.verification_transparency': 'Verificare și transparență',

        # Index Page - FAQ
        'index.faq_label': '[ÎNTREBĂRI FRECVENTE]',
        'index.faq_title': 'Suntem pasionați de combaterea schimbărilor climatice într-un mod tangibil',
        'index.faq_desc': 'Liderii climatici de astăzi au nevoie de acces la date, sfaturi de specialitate și, mai presus de toate, inventar de credite carbon la prețuri care se potrivesc strategiilor lor de sustenabilitate.',
        'index.faq_q1': 'Pot propune un proiect sau o idee de parteneriat?',
        'index.faq_a1': 'Da, absolut! Primim cu plăcere propuneri de proiecte și idei de parteneriat de la persoane fizice, organizații și companii. Dacă ai un proiect care contribuie la reducerea carbonului, reîmpădurire sau dezvoltare sustenabilă, te rugăm să ne contactezi prin formularul de contact sau email. Echipa noastră va analiza propunerea ta și îți va răspunde în 5-7 zile lucrătoare.',
        'index.faq_q2': 'Cum pot avea încredere că creditele mele carbon nu contribuie la greenwashing?',
        'index.faq_a2': 'Toate creditele noastre carbon sunt verificate prin standarde recunoscute internațional și înregistrate pe blockchain pentru transparență completă. Fiecare credit este trasabil de la emitere până la retragere, asigurând că nu există dublă contabilizare. Lucrăm doar cu proiecte certificate care trec prin audituri riguroase de la terți, iar tu poți accesa documentație detaliată pentru fiecare proiect din portofoliul tău.',
        'index.faq_q3': 'Ce tipuri de proiecte de credite carbon sunt disponibile?',
        'index.faq_a3': 'Oferim un portofoliu divers de proiecte de credite carbon incluzând: inițiative de reîmpădurire și împădurire, evitarea defrișărilor (REDD+), proiecte de energie regenerabilă, captarea metanului din depozite de deșeuri și agricultură, practici de agricultură sustenabilă și programe de conservare bazate pe comunitate. Fiecare tip de proiect are caracteristici și co-beneficii diferite, permițându-ți să alegi proiecte care se aliniază cu valorile tale.',

        # About Us Page - Secondary Nav
        'about.nav.our_partners': 'Partenerii noștri',
        'about.nav.impact': 'Impact',
        'about.nav.mission': 'Misiune',
        'about.nav.faq': 'Întrebări frecvente',

        # About Us Page - Hero
        'about.hero_title_1': 'Creăm echilibru într-o',
        'about.hero_title_2': 'lume în schimbare construită pe',
        'about.hero_title_highlight': 'responsabilitate',
        'about.hero_description': 'Credem că progresul se construiește prin scop. Din 2015, am unit mii de voluntari, organizații și comunități sub un singur obiectiv: să creștem o Românie mai responsabilă, unde fiecare acțiune contribuie la un viitor sustenabil.',
        'about.get_started': 'ÎNCEPE ACUM',

        # About Us Page - Recognized By
        'about.recognized_by': 'Recunoscuți de',

        # About Us Page - Our Impact
        'about.our_impact_label': '[IMPACTUL NOSTRU]',
        'about.our_impact_title_1': 'Expertiza de teren întâlnește',
        'about.our_impact_title_2': 'integritatea științifică',
        'about.our_impact_description': 'Echipa noastră profesională aduce rigoare științifică, înțelegere operațională și experiență în sisteme reale fiecărui proiect, astfel încât să poți cumpăra cu claritate și încredere.',
        'about.stat_co2_value': '10k+',
        'about.stat_co2_label_1': 'tone de CO',
        'about.stat_co2_label_2': 'emisii compensate',
        'about.stat_projects_value': '140',
        'about.stat_projects_label': 'proiecte verificate',
        'about.stat_trees_value': '350.000+',
        'about.stat_trees_label_1': 'copaci plantați și/sau',
        'about.stat_trees_label_2': 'gestionați sustenabil',

        # About Us Page - Our Mission
        'about.our_mission_label': '[MISIUNEA NOASTRĂ]',
        'about.our_mission_title_1': 'Restaurăm natura și rezolvăm',
        'about.our_mission_title_2': 'schimbările climatice',
        'about.our_mission_description': 'Născuți dintr-o credință comună că implicarea civică poate transforma o națiune, Creștem România Împreună este o organizație non-profit dedicată construirii unor comunități mai puternice și mai conștiente.',
        'about.who_we_are': 'Cine suntem',
        'about.who_we_are_desc': 'Născuți dintr-o credință comună că implicarea civică poate transforma o națiune, Creștem România Împreună este o organizație non-profit dedicată construirii unor comunități mai puternice și mai conștiente.',
        'about.what_we_do': 'Ce facem',
        'about.what_we_do_desc': 'Acționăm la intersecția responsabilității sociale, protecției mediului și educației, împuternicind indivizii și partenerii să creeze schimbări reale prin acțiune colectivă.',
        'about.what_we_stand_for': 'Ce reprezentăm',
        'about.what_we_stand_for_desc': 'Progresul începe acolo unde oamenii, ideile și scopul se aliniază. Misiunea noastră este să creăm schimbări durabile conectând conștientizarea cu acțiunea și transformând angajamentul în impact măsurabil.',

        # About Us Page - Core Values
        'about.core_values_title_1': 'Munca noastră este ghidată de',
        'about.core_values_title_2': '3 valori esențiale',
        'about.core_values': 'VALORI DE BAZĂ',
        'about.value_social': 'IMPLICARE SOCIALĂ',
        'about.value_responsibility': 'RESPONSABILITATE',
        'about.value_integrity': 'INTEGRITATE',

        # About Us Page - FAQ
        'about.faq_label': '[DESPRE NOI]',
        'about.faq_title_1': 'Suntem pasionați de combaterea',
        'about.faq_title_2': 'schimbărilor climatice într-un',
        'about.faq_title_3': 'mod tangibil',
        'about.faq_description': 'Întrebările bune duc la înțelegere semnificativă. Descoperă ce definește organizația noastră și principiile pe care le susținem. Dacă ai mai multe curiozități, contactează-ne! Echipa noastră este întotdeauna bucuroasă să împărtășească mai multe despre munca noastră și impactul pe care îl creăm.',
        'about.faq_q1': 'Ce ne face diferiți?',
        'about.faq_a1': 'Angajamentul nostru față de transparență, rigoare științifică și impact condus de comunitate ne diferențiază. Combinăm expertiza de mediu profundă cu implicarea de bază pentru a oferi rezultate măsurabile și verificabile în care poți avea încredere.',
        'about.faq_q2': 'Ce ne inspiră munca?',
        'about.faq_a2': 'Suntem inspirați de credința că fiecare acțiune individuală contribuie la schimbare colectivă. Dedicarea voluntarilor noștri, încrederea partenerilor noștri și impactul vizibil asupra peisajelor României ne conduc înainte în fiecare zi.',
        'about.faq_q3': 'Cum ne alegem proiectele?',
        'about.faq_a3': 'Selectăm proiectele pe baza potențialului lor de impact de mediu, beneficiului comunitar și validității științifice. Fiecare proiect trece printr-o evaluare riguroasă pentru a ne asigura că îndeplinește standardele internaționale pentru compensarea carbonului și dezvoltare sustenabilă.',

        # Get in Touch Page - Hero
        'contact.title': 'Contactează-ne',
        'contact.description': 'Cumpără credite carbon verificate cu impact măsurabil, alimentate de AI și securizate prin blockchain pentru acțiune climatică transparentă și de încredere.',
        'contact.how_help': 'Cum te putem ajuta?',
        'contact.tab_invest': 'Investește în natură',
        'contact.tab_brand': 'Ajută-ți brandul să reducă emisiile',
        'contact.tab_project': 'Prezintă proiectul tău carbon',

        # Get in Touch Page - Form 1: Invest in nature
        'contact.invest_title': 'Investește în natură',
        'contact.invest_subtitle': 'Pentru persoane fizice care doresc să achiziționeze credite carbon verificate',
        'contact.form_first_name': 'Prenume*',
        'contact.form_last_name': 'Nume*',
        'contact.form_email': 'Email*',
        'contact.form_work_email': 'Email de serviciu*',
        'contact.form_phone': 'Număr de telefon',
        'contact.form_subject': 'Subiect*',
        'contact.form_message': 'Dacă dorești să împărtășești detalii suplimentare, te rugăm să le incluzi aici*',
        'contact.consent_communications': 'Sunt de acord să primesc comunicări de la ACRI referitoare la solicitarea mea*',
        'contact.consent_data': 'Autorizez ACRI să rețină și să prelucreze datele mele personale*',
        'contact.privacy_notice': 'Continuând, accepți',
        'contact.privacy_policy': 'Politica de Confidențialitate ACRI',
        'contact.submit': 'Trimite',

        # Get in Touch Page - Form 1 Questions
        'contact.goal_question': 'Care este obiectivul tău principal cu creditele carbon?',
        'contact.goal_personal': 'Compensare carbon personală',
        'contact.goal_nature': 'Susținerea naturii și biodiversității',
        'contact.goal_sustainable': 'Alegere pentru un stil de viață sustenabil',
        'contact.projects_question': 'Ce tip de proiecte te inspiră cel mai mult?',
        'contact.projects_forest': 'Conservarea pădurilor și reîmpădurire',
        'contact.projects_agriculture': 'Restaurarea solului și agricolă',
        'contact.matters_question': 'Ce contează cel mai mult pentru tine când alegi credite?',
        'contact.matters_verified': 'Impact verificat',
        'contact.matters_transparency': 'Transparență',
        'contact.matters_community': 'Beneficiul comunității locale',

        # Get in Touch Page - Form 2: Help your brand
        'contact.brand_title': 'Ajută-ți brandul să reducă emisiile',
        'contact.brand_subtitle': 'Pentru companii și organizații care doresc să compenseze',
        'contact.form_company': 'Numele companiei*',
        'contact.company_goal_question': 'Care este obiectivul principal de sustenabilitate al companiei tale?',
        'contact.company_goal_neutrality': 'Atingerea neutralității carbon',
        'contact.company_goal_green': 'Susținerea proiectelor verzi certificate',
        'contact.company_goal_engage': 'Implicarea clienților în acțiunea climatică',
        'contact.timeline_question': 'Când planifici să inițiezi următoarea achiziție de compensare carbon?',
        'contact.timeline_3months': 'În 3 luni',
        'contact.timeline_this_year': 'Mai târziu anul acesta',
        'contact.timeline_exploring': 'Încă explorez opțiunile',

        # Get in Touch Page - Form 3: Introduce your project
        'contact.project_title': 'Prezintă proiectul tău carbon',
        'contact.project_subtitle': 'Pentru dezvoltatori de proiecte sau organizații care oferă credite carbon',
        'contact.form_county': 'În ce județ se află proiectul?*',
        'contact.stage_question': 'În ce stadiu se află proiectul tău în prezent?',
        'contact.stage_concept': 'Concept / planificare',
        'contact.stage_development': 'În dezvoltare',
        'contact.stage_ready': 'Gata să fie verificat și să emită credite',
        'contact.type_question': 'Ce tip de proiect derulezi?',
        'contact.type_reforestation': 'Reîmpădurire sau conservarea pădurilor',
        'contact.type_agriculture': 'Agricultură sau carbon din sol',
        'contact.type_other': 'Altul',

        # Methodology Pages - Common
        'methodology.romania': 'România',
        'methodology.about': 'Despre',
        'methodology.sdg_title': 'Obiective de Dezvoltare Durabilă',
        'methodology.projects_using': 'Proiecte care folosesc această metodologie',
        'methodology.projects': 'proiecte',
        'methodology.buy_from': 'Cumpără de la',
        'methodology.available_credits': 'Total credite disponibile',
        'methodology.forecasted_delivery': 'Livrare totală prognozată',

        # Forest Revitalization Page
        'forest.title': 'Revitalizare Forestieră',
        'forest.about_p1': 'A.C.R.I. consolidează peisajele forestiere ale României prin eforturi de revitalizare pe termen lung care se concentrează pe restaurarea zonelor degradate și extinderea acoperirii cu păduri native. Prin plantarea copacilor pentru generarea de credite carbon, ajutăm la reconstruirea ecosistemelor, stabilizarea solurilor vulnerabile și susținerea revenirii biodiversității. Dincolo de sechestrarea carbonului, eforturile noastre de reîmpădurire contribuie la un aer mai sănătos, o calitate a vieții îmbunătățită și recuperarea echilibrului ecologic.',
        'forest.about_p2': 'Prin propriul nostru proiect, Plantează în România, plantăm copaci noi și îi îngrijim pe tot parcursul anului, asigurând rate ridicate de supraviețuire și reziliență ecologică pe termen lung. Fiecare copac plantat devine parte dintr-un angajament mai larg și măsurabil pentru un viitor sustenabil și pentru consolidarea patrimoniului natural al României.',

        # Regenerative Agriculture Page
        'agriculture.title': 'Agricultură Regenerativă',
        'agriculture.about_p1': 'A.C.R.I. promovează practici de agricultură regenerativă care restaurează sănătatea solului și captează carbon în mod natural. Lucrăm cu fermieri care folosesc metode fără arat pentru a proteja terenul, a crește biodiversitatea solului și a reduce emisiile. Prin aceste proiecte, generăm credite carbon de înaltă calitate care susțin atât acțiunea climatică, cât și agricultura sustenabilă.',
        'agriculture.about_p2': 'Colaborând strâns cu comunitățile locale, A.C.R.I. ajută la crearea de sisteme agricole pe termen lung care sunt reziliente, productive și stabile economic. Fiecare proiect contribuie la o schimbare mai amplă către metode agricole care lucrează cu procesele naturale, oferind beneficii de mediu măsurabile în timp ce susțin fermierii în adaptarea la un climat în schimbare.',

        # SDG Descriptions - SDG 3
        'sdg.3.title': 'ASIGURAREA UNEI VIEȚI SĂNĂTOASE ȘI PROMOVAREA BUNĂSTĂRII PENTRU TOATE VÂRSTELE',
        'sdg.3.description': 'A.C.R.I. susține ODD 3 prin avansarea inițiativelor din România care îmbunătățesc bunăstarea mediului și a comunității. Prin plantarea de copaci la scară largă și agricultura regenerativă fără arat, ajutăm la îmbunătățirea calității aerului, protejarea resurselor de apă și cultivarea unor soluri mai sănătoase. Aceste practici bazate pe natură reduc riscurile de mediu și susțin vieți mai sănătoase pentru oameni de toate vârstele.',

        # SDG Descriptions - SDG 11
        'sdg.11.title': 'ORAȘE ȘI COMUNITĂȚI DURABILE, INCLUZIVE, SIGURE ȘI REZILIENTE',
        'sdg.11.description': 'A.C.R.I. contribuie la ODD 11 prin susținerea practicilor de utilizare a terenurilor în România care consolidează reziliența comunităților locale. Prin proiecte de reînnoire a pădurilor și peisaje agricole regenerative, ajutăm la crearea de medii mai curate, mai sigure și mai stabile în jurul așezărilor rurale. Aceste eforturi reduc presiunile asupra ecosistemelor din apropiere, promovează utilizarea sustenabilă a resurselor și sprijină comunitățile în construirea unei relații mai echilibrate cu terenul de care depind.',

        # SDG Descriptions - SDG 13
        'sdg.13.title': 'ACȚIUNE URGENTĂ PENTRU COMBATEREA SCHIMBĂRILOR CLIMATICE ȘI A IMPACTULUI ACESTORA',
        'sdg.13.description_forest': 'A.C.R.I. contribuie la ODD 13 prin sechestrarea activă a carbonului prin proiecte de reîmpădurire și agricultură regenerativă în toată România. Inițiativele noastre combat direct schimbările climatice prin captarea CO2 din atmosferă, reducerea concentrațiilor de gaze cu efect de seră și construirea de ecosisteme reziliente la climă care se pot adapta la condițiile de mediu în schimbare.',
        'sdg.13.description_agriculture': 'A.C.R.I. contribuie la ODD 13 prin sechestrarea activă a carbonului prin agricultură regenerativă și practici de agricultură fără arat în toată România. Inițiativele noastre combat direct schimbările climatice prin captarea CO2 în soluri sănătoase, reducerea emisiilor de gaze cu efect de seră din agricultura convențională și construirea de sisteme agricole reziliente la climă care se pot adapta la condițiile de mediu în schimbare.',

        # SDG Descriptions - SDG 15
        'sdg.15.title': 'PROTEJAREA, RESTAURAREA ȘI PROMOVAREA UTILIZĂRII DURABILE A ECOSISTEMELOR TERESTRE',
        'sdg.15.description_forest': 'A.C.R.I. contribuie la ODD 15 prin restaurarea peisajelor forestiere degradate și promovarea biodiversității în toată România. Eforturile noastre de reîmpădurire ajută la reconstruirea habitatelor naturale, protejarea speciilor pe cale de dispariție și asigurarea gestionării sustenabile a ecosistemelor terestre pentru generațiile viitoare.',
        'sdg.15.description_agriculture': 'A.C.R.I. contribuie la ODD 15 prin promovarea practicilor de agricultură regenerativă care restaurează sănătatea solului și protejează ecosistemele terestre din România. Metodele noastre de agricultură fără arat ajută la reconstruirea biodiversității naturale a solului, prevenirea eroziunii și asigurarea gestionării sustenabile a terenurilor agricole pentru generațiile viitoare.',

        # Project Details Page
        'project.details': 'Detalii',
        'project.issued_credits': 'Credite emise',
        'project.buy_now': 'Cumpără acum',
        'project.available_credits': 'Credite disponibile',
        'project.estimated_deliveries': 'Livrări estimate',
        'project.general_info': 'Informații generale',
        'project.status': 'Status',
        'project.project_id': 'ID Proiect',
        'project.methodology': 'Metodologie',
        'project.validation': 'Validare și verificare',
        'project.documents': 'Documente',
        'project.history': 'Istoricul proiectului',
        'project.previous_step': 'pasul anterior',
        'project.next_step': 'pasul următor',
        'project.timeline.registration': 'Înregistrare proiect',
        'project.timeline.validation': 'Validare completă',
        'project.timeline.verification': 'Verificare completă',
        'project.timeline.credits_issued': 'Credite emise',
        'project.timeline.credits_retired': 'Credite retrase',

        # Adopt Tree Page
        'adopt_tree.page_title': 'Adoptă un Arbore - Plantează în România',
        'adopt_tree.nav_about': 'Despre proiect',
        'adopt_tree.nav_community': 'Comunitate',
        'adopt_tree.nav_steps': 'Proces',
        'adopt_tree.nav_sdg': 'Obiective SDG',
        'adopt_tree.nav_faq': 'FAQ',
        'adopt_tree.hero_title_1': 'Plantează ideea unui',
        'adopt_tree.hero_title_2': 'viitor mai verde,',
        'adopt_tree.hero_title_3': 'adoptând un arbore',
        'adopt_tree.hero_description': 'Fiecare arbore leagă pământul, aerul și oamenii într-un ecosistem viu. Pădurile devin refugii pentru faună și floră, locuri unde natura respiră odată cu noi. Prin adopția unui arbore, contribui la construirea poveștilor în care natura și oamenii coexistă.',
        'adopt_tree.cta_adopt': 'ADOPTĂ UN ARBORE',
        'adopt_tree.about_label': '[DESPRE PROIECT]',
        'adopt_tree.about_title_1': 'Plantează în România',
        'adopt_tree.about_title_2': 'Construind un viitor mai verde',
        'adopt_tree.about_p1': 'Plantează în România este un proiect dedicat naturii, care reunește oameni pentru a proteja mediul și ecosistemele. Îi implică activ în plantări și acțiuni de restaurare a teritoriilor degradate, contribuind la întărirea soluțiilor, crearea de noi păduri și protejarea biodiversității. Prin voluntariat și implicare locală, fiecare arbore plantat ajută la regenerarea naturii și la consolidarea ecosistemelor locale.',
        'adopt_tree.about_p2': 'Adopția unui arbore îți permite să susții direct Împădurirea în România, alegând proiectul și numărul de arbori pe care vrei să îi adopți. Contribuie la plantarea și îngrijirea arborilor, protejarea solului și a biodiversității, și promovează biodiversificarea. După adopție, primești o diplomă anuală personalizată care atestă numărul de arbori adoptați și proiectele pe care le susții.',
        'adopt_tree.trees_planted_label': 'Arbori plantați prin program',
        'adopt_tree.trees_unit': 'arbori',
        'adopt_tree.adopt_now_label': 'Fă o diferență astăzi',
        'adopt_tree.adopt_now_cta': 'Adoptă acum',
        'adopt_tree.co2_label': 'CO₂ capturat anual',
        'adopt_tree.oxygen_label': 'Oxigen produs anual',
        'adopt_tree.per_tree': 'arbore',
        'adopt_tree.steps_description': 'Printr-un proces simplu și transparent, poți susține împădurirea și restaurarea ecologică în România. Fiecare pas te aduce mai aproape de a face o diferență reală.',
        'adopt_tree.community_label': '[FII PARTE DIN COMUNITATEA NOASTRĂ]',
        'adopt_tree.community_title': 'Alătură-te unui demers care reconstruiește echilibrul natural',
        'adopt_tree.benefit_1_title': 'Susține proiecte de mediu cu impact social',
        'adopt_tree.benefit_1_desc': 'Implicarea în proiectele noastre înseamnă mai mult decât plantarea naturii. Fiecare acțiune este gândită pentru a răspunde unor nevoi reale ale comunităților, de la protejarea diversității și a solului până la crearea unor spații mai sigure și mai sănătoase pentru oameni.',
        'adopt_tree.benefit_2_title': 'Construiește educație ecologică',
        'adopt_tree.benefit_2_desc': 'Prin participări în cadrul proiectelor de educație ecologică în activități locale, contribuie la formarea unei relații autentice între oameni și natură. Educația ecologică transformă oameni responsabili și deprinde obiceiuri despre responsabilitate și grijă față de mediu.',
        'adopt_tree.benefit_3_title': 'Sprijină regenerarea naturii',
        'adopt_tree.benefit_3_desc': 'De la împădurirea de păduri noi la îngrijirea celor existente, acțiunile noastre urmăresc refacerea echilibrului natural pe termen lung. Fiecare arbore plantat este o investiție într-un viitor mai stabil, în care natura și comunitățile cresc împreună.',
        'adopt_tree.steps_label': '[ETAPELE PROCESULUI]',
        'adopt_tree.steps_title': 'Parcursul adopției unui arbore',
        'adopt_tree.step_1_title': 'DECIDE UNDE TE IMPLICI',
        'adopt_tree.step_1_desc': 'Selectezi proiectul de împădurire dorit și numărul de arbori pe care vrei să îi adopți. În funcție de locație și impact pe care vrei să îl ai.',
        'adopt_tree.step_2_title': 'CONFIRMĂ CONTRIBUȚIA',
        'adopt_tree.step_2_desc': 'Vei avea suma totală calculată automat per arbore, pe an, apoi finalizezi plata online, rapid și sigur, prin PayPal sau card bancar.',
        'adopt_tree.step_3_title': 'PRIMEȘTI RECUNOAȘTEREA',
        'adopt_tree.step_3_desc': 'După confirmarea plății, îți generezi o diplomă anuală personalizată, care atestă numărul de arbori adoptați și proiectele pe care le susții.',
        'adopt_tree.sdg_label': '[OBIECTIVELE PE CARE LE PROMOVĂM]',
        'adopt_tree.sdg_title': 'Obiective de dezvoltare durabilă',
        'adopt_tree.sdg_description': 'Obiectivele de dezvoltare durabilă (SDG-urile) sunt scopuri globale stabilite pentru a crea o lume mai echilibrată și durabilă. Prin proiectele noastre de împădurire susținem direct orașe și comunități durabile (SDG 11), acțiune pentru climă (SDG 13) și viață pe uscat (SDG 15), transformând fiecare arbore adoptat într-un impact vizibil asupra mediului și comunităților din România.',
        'adopt_tree.sdg_tab_1': 'SDG 11 - Orașe și comunități',
        'adopt_tree.sdg_tab_2': 'SDG 13 - Acțiune pentru climă',
        'adopt_tree.sdg_tab_3': 'SDG 15 - Viață pe uscat',
        'adopt_tree.sdg_11_title': 'Orașe și Comunități Durabile',
        'adopt_tree.sdg_11_desc': 'Promovează orașe inclusive, sigure, rezistente și durabile. În care oamenii trăiesc în armonie cu natura și infrastructura susține bunăstarea comunității.',
        'adopt_tree.sdg_13_title': 'Acțiune pentru Climă',
        'adopt_tree.sdg_13_desc': 'Ia măsuri urgente pentru combaterea schimbărilor climatice și a impactului acestora prin reducerea emisiilor, adaptare și creșterea rezilienței climatice.',
        'adopt_tree.sdg_15_title': 'Viață pe Uscat',
        'adopt_tree.sdg_15_desc': 'Protejează, restaurează și promovează utilizarea durabilă a ecosistemelor terestre, gestionează durabil pădurile, combate deșertificarea, oprește și inversează degradarea terenurilor și oprește pierderea biodiversității.',
        'adopt_tree.faq_label': '[FAQ]',
        'adopt_tree.faq_title': 'Oferim continuitate unui peisaj demn de reputația noastră',
        'adopt_tree.faq_description': 'Pentru orice întrebări sau informații suplimentare despre asociație și proiectele pe care le derulăm, vă invităm cu drag să ne contactați folosind butonul de mai jos.',
        'adopt_tree.faq_q1': 'Ce reprezintă Asociația Creștem România Împreună?',
        'adopt_tree.faq_a1': 'Creștem România Împreună este o asociație non-profit dedicată protecției mediului și dezvoltării durabile în România. Ne concentrăm pe proiecte de împădurire, educație ecologică și implicare comunitară.',
        'adopt_tree.faq_q2': 'Cum îmi pot obține diploma pentru implicare?',
        'adopt_tree.faq_a2': 'După finalizarea contribuției, vei primi automat o diplomă digitală personalizată pe email. O poți descărca și printa din contul tău, în secțiunea Portofoliu.',
        'adopt_tree.faq_q3': 'Cum pot participa și la alte proiecte din cadrul Plantează în România?',
        'adopt_tree.faq_a3': 'Da! Avem mai multe proiecte în desfășurare și întotdeauna așteptăm voluntari noi. Verifică pagina noastră de proiecte sau contactează-ne pentru a afla despre oportunitățile viitoare.',
    }
}


@app.before_request
def set_default_language():
    """Setează limba implicită în sesiune dacă nu există"""
    if 'language' not in session:
        session['language'] = 'en'
    # Asigură persistența sesiunii
    session.permanent = True


@app.context_processor
def inject_translations():
    """Injectează funcția de traducere în toate template-urile"""
    def t(key):
        lang = session.get('language', 'en')
        return TRANSLATIONS.get(lang, TRANSLATIONS['en']).get(key, key)

    def get_lang():
        return session.get('language', 'en')

    return {'t': t, 'lang': get_lang()}


@app.template_filter('format_date')
def format_date_filter(value):
    """Format dată"""
    if value is None:
        return ''
    return value


# ============================================
# RUTE PUBLICE
# ============================================
@app.route('/set-language/<lang>')
def set_language(lang):
    """Setează limba preferată"""
    if lang in ['en', 'ro']:
        session['language'] = lang
    next_url = request.args.get('next', '/')
    return redirect(next_url)


@app.route('/')
def index():
    """Pagină principală"""
    return render_template('index.html')


@app.route('/about-us')
def about_us():
    """Pagină despre noi"""
    return render_template('about-us.html')


@app.route('/adopt-tree')
def adopt_tree():
    """Pagină Adoptă un arbore - Plantează în România"""
    return render_template('adopt-tree.html')


@app.route('/adopt-tree/checkout')
def adopt_tree_checkout():
    """Pagină checkout pentru adoptare copaci - accesibilă fără login"""
    planting_projects = crm.get_planting_projects()
    return render_template('adopt-tree-checkout.html', planting_projects=planting_projects)


@app.route('/get-in-touch', methods=['GET', 'POST'])
def get_in_touch():
    """Pagină contact"""
    if request.method == 'POST':
        # TODO: Procesare formular contact
        flash('Mesajul a fost trimis cu succes!', 'success')
        return redirect(url_for('get_in_touch'))
    return render_template('get-in-touch.html')


# ============================================
# RUTE AUTENTIFICARE
# ============================================
@app.route('/login', methods=['GET', 'POST'])
def login():
    """Pagină autentificare"""
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))

    if request.method == 'POST':
        email = request.form.get('email')
        password = request.form.get('password')

        # Utilizează serviciul de autentificare real
        success, message, user_data = auth_service.login(email, password)

        if success and user_data:
            # Salvează în sesiunea Flask-Login
            session['user_data'] = user_data

            user = User(
                id=user_data['id'],
                email=user_data['email'],
                name=user_data.get('name', ''),
                company_name=user_data.get('profile', {}).get('company_name'),
                user_type=user_data.get('profile', {}).get('user_type', 'individual'),
                created_at=user_data.get('profile', {}).get('created_at')
            )
            login_user(user)

            next_page = request.args.get('next')
            return redirect(next_page or url_for('dashboard'))
        else:
            flash(message or 'Email sau parolă incorectă.', 'error')

    return render_template('login.html')


@app.route('/logout')
def logout():
    """Deconectare"""
    # Utilizează serviciul de autentificare pentru logout
    auth_service.logout()
    session.pop('user_data', None)
    logout_user()
    flash('Ați fost deconectat.', 'info')
    return redirect(url_for('index'))


@app.route('/register', methods=['GET', 'POST'])
def register():
    """Înregistrare utilizator nou"""
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))

    if request.method == 'POST':
        # Colectează datele din formular
        user_data = {
            'name': request.form.get('name', ''),
            'email': request.form.get('email', ''),
            'phone': request.form.get('phone', ''),
            'password': request.form.get('password', ''),
            'address': request.form.get('address', ''),
            'county': request.form.get('county', ''),
            'city': request.form.get('city', ''),
            'bio': request.form.get('bio', '')
        }

        # Utilizează serviciul de autentificare
        success, message = auth_service.register(user_data)

        if success:
            flash(message or 'Contul a fost creat. Vă puteți autentifica.', 'success')
            return redirect(url_for('login'))
        else:
            flash(message or 'Eroare la înregistrare.', 'error')

    return redirect(url_for('login') + '#register')


@app.route('/forgot-password', methods=['GET', 'POST'])
def forgot_password():
    """Solicită resetarea parolei"""
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))

    if request.method == 'POST':
        email = request.form.get('email', '')

        success, message = auth_service.request_password_reset(email)

        if success:
            flash(message, 'success')
        else:
            flash(message, 'error')

        return redirect(url_for('forgot_password'))

    return render_template('forgot-password.html')


@app.route('/reset-password', methods=['GET', 'POST'])
def reset_password():
    """Pagină pentru resetarea parolei cu token"""
    if current_user.is_authenticated:
        return redirect(url_for('dashboard'))

    # Parametri din URL (din link-ul trimis pe email)
    token = request.args.get('token', '')
    user_id = request.args.get('userId', '') or request.args.get('user_id', '')

    if request.method == 'POST':
        token = request.form.get('token', token)
        user_id = request.form.get('userId', user_id)
        new_password = request.form.get('password', '')
        confirm_password = request.form.get('confirm_password', '')

        success, message = auth_service.apply_password_reset(token, user_id, new_password, confirm_password)

        if success:
            flash(message, 'success')
            return redirect(url_for('login'))
        else:
            flash(message, 'error')

    return render_template('reset-password.html', token=token, user_id=user_id)


# ============================================
# RUTE PROTEJATE (necesită autentificare)
# ============================================
@app.route('/dashboard')
@login_required
def dashboard():
    """Dashboard proiecte"""
    page = request.args.get('page', 1, type=int)
    methodology = request.args.get('methodology')
    status = request.args.get('status')

    filters = {}
    if methodology:
        filters['methodology'] = methodology
    if status:
        filters['status'] = status

    data = crm.get_projects(filters=filters, page=page)
    stats = crm.get_stats()

    return render_template('dashboard.html',
                           projects=data['projects'],
                           pagination=data['pagination'],
                           stats=stats)


@app.route('/portfolio')
@login_required
def portfolio():
    """Portofoliu utilizator"""
    portfolio_data = crm.get_portfolio(current_user.id)
    return render_template('portfolio.html', portfolio=portfolio_data)


@app.route('/checkout')
@login_required
def checkout():
    """Pagină checkout"""
    return render_template('checkout.html')


@app.route('/project/<project_id>')
@login_required
def project_details(project_id):
    """Detalii proiect"""
    project = crm.get_project_details(project_id)
    return render_template('project-details.html', project=project)


@app.route('/methodology/forest-revitalization')
@login_required
def forest_revitalization():
    """Metodologie Forest Revitalization"""
    return render_template('forest-revitalization.html')


@app.route('/methodology/regenerative-agriculture')
@login_required
def regenerative_agriculture():
    """Metodologie Regenerative Agriculture"""
    return render_template('regenerative-agriculture.html')


@app.route('/thank-you')
@login_required
def thank_you():
    """Pagină mulțumire după cumpărare"""
    return render_template('thank-you.html')


# ============================================
# ERROR HANDLERS
# ============================================
@app.errorhandler(404)
def page_not_found(e):
    """Pagină 404"""
    return render_template('404.html'), 404


@app.errorhandler(500)
def internal_error(e):
    """Eroare server"""
    return render_template('500.html'), 500


# ============================================
# RUN
# ============================================
if __name__ == '__main__':
    app.run(debug=True, port=5000)
