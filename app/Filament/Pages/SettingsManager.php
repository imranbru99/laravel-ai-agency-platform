<?php

namespace App\Filament\Pages;

use App\Services\SettingsService;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use UnitEnum;

class SettingsManager extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'System & Access';

    protected static ?string $navigationLabel = 'Platform Settings';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.settings-manager';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_settings') ?? false;
    }

    public function mount(): void
    {
        $s = app(SettingsService::class);
        $brandName = $s->get('brand.name', ['en' => '', 'bn' => '']);
        $brandTagline = $s->get('brand.tagline', ['en' => '', 'bn' => '']);
        $brandFooter = $s->get('brand.footer_note', ['en' => '', 'bn' => '']);
        $address = $s->get('contact.address', ['en' => '', 'bn' => '']);
        $hours = $s->get('contact.hours', ['en' => '', 'bn' => '']);
        $seoDesc = $s->get('seo.default_description', ['en' => '', 'bn' => '']);
        $maintMsg = $s->get('maintenance.message', ['en' => '', 'bn' => '']);

        $this->form->fill([
            'brand_name_en' => $brandName['en'] ?? '',
            'brand_name_bn' => $brandName['bn'] ?? '',
            'brand_tagline_en' => $brandTagline['en'] ?? '',
            'brand_tagline_bn' => $brandTagline['bn'] ?? '',
            'brand_footer_en' => $brandFooter['en'] ?? '',
            'brand_footer_bn' => $brandFooter['bn'] ?? '',
            'brand_logo_light' => $s->get('brand.logo_light'),
            'brand_logo_dark' => $s->get('brand.logo_dark'),
            'brand_favicon' => $s->get('brand.favicon'),

            'theme_primary_color' => $s->get('theme.primary_color', '#4f46e5'),
            'theme_secondary_color' => $s->get('theme.secondary_color', '#0ea5e9'),
            'theme_accent_color' => $s->get('theme.accent_color', '#10b981'),

            'contact_email' => $s->get('contact.email'),
            'contact_phone' => $s->get('contact.phone'),
            'contact_whatsapp' => $s->get('contact.whatsapp'),
            'contact_address_en' => $address['en'] ?? '',
            'contact_address_bn' => $address['bn'] ?? '',
            'contact_hours_en' => $hours['en'] ?? '',
            'contact_hours_bn' => $hours['bn'] ?? '',
            'contact_map_embed_url' => $s->get('contact.map_embed_url'),
            'contact_latitude' => $s->get('contact.latitude'),
            'contact_longitude' => $s->get('contact.longitude'),

            'currency_code' => $s->get('currency.code', 'USD'),
            'currency_symbol' => $s->get('currency.symbol', '$'),
            'currency_position' => $s->get('currency.position', 'before'),
            'currency_tax_rate_percent' => $s->get('currency.tax_rate_percent', 0),

            'social_linkedin' => $s->get('social.linkedin'),
            'social_github' => $s->get('social.github'),
            'social_x' => $s->get('social.x'),
            'social_facebook' => $s->get('social.facebook'),
            'social_youtube' => $s->get('social.youtube'),

            'mail_from_name' => $s->get('mail.from_name'),
            'mail_from_address' => $s->get('mail.from_address'),
            'mail_notification_email' => $s->get('mail.notification_email'),

            'ai_provider' => $s->get('ai.provider', 'openai'),
            'ai_openai_api_key' => '',
            'ai_openai_model' => $s->get('ai.openai_model', 'gpt-4o-mini'),
            'ai_gemini_api_key' => '',
            'ai_gemini_model' => $s->get('ai.gemini_model', 'gemini-2.0-flash'),
            'ai_daily_spend_cap_usd' => $s->get('ai.daily_spend_cap_usd', 5.0),
            'ai_max_tokens_per_request' => $s->get('ai.max_tokens_per_request', 800),
            'ai_demo_rate_limit_per_min' => $s->get('ai.demo_rate_limit_per_min', 8),
            'ai_temperature' => $s->get('ai.temperature', 0.3),

            'payments_manual_enabled' => (bool) $s->get('payments.manual_enabled', true),
            'payments_manual_instructions' => $s->get('payments.manual_instructions'),
            'payments_stripe_enabled' => (bool) $s->get('payments.stripe_enabled', false),
            'payments_stripe_public_key' => $s->get('payments.stripe_public_key'),
            'payments_stripe_secret_key' => '',
            'payments_stripe_webhook_secret' => '',
            'payments_sslcommerz_enabled' => (bool) $s->get('payments.sslcommerz_enabled', false),
            'payments_sslcommerz_sandbox' => (bool) $s->get('payments.sslcommerz_sandbox', true),
            'payments_sslcommerz_store_id' => $s->get('payments.sslcommerz_store_id'),
            'payments_sslcommerz_store_password' => '',

            'languages_default' => $s->get('languages.default', 'en'),

            'seo_meta_title_suffix' => $s->get('seo.meta_title_suffix'),
            'seo_default_desc_en' => $seoDesc['en'] ?? '',
            'seo_default_desc_bn' => $seoDesc['bn'] ?? '',
            'seo_robots_txt' => $s->get('seo.robots_txt'),
            'seo_llms_txt_intro' => $s->get('seo.llms_txt_intro'),

            'maintenance_enabled' => (bool) $s->get('maintenance.enabled', false),
            'maintenance_message_en' => $maintMsg['en'] ?? '',
            'maintenance_message_bn' => $maintMsg['bn'] ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('Brand & Theme')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('brand_name_en')->label('Company Name (EN)')->required(),
                                    TextInput::make('brand_name_bn')->label('Company Name (BN)'),
                                    TextInput::make('brand_tagline_en')->label('Tagline (EN)'),
                                    TextInput::make('brand_tagline_bn')->label('Tagline (BN)'),
                                    TextInput::make('brand_footer_en')->label('Footer Note (EN)'),
                                    TextInput::make('brand_footer_bn')->label('Footer Note (BN)'),
                                ]),
                                Grid::make(3)->schema([
                                    FileUpload::make('brand_logo_light')->label('Logo (Light Mode)')->disk('public')->directory('branding')->image(),
                                    FileUpload::make('brand_logo_dark')->label('Logo (Dark Mode)')->disk('public')->directory('branding')->image(),
                                    FileUpload::make('brand_favicon')->label('Favicon')->disk('public')->directory('branding')->image(),
                                ]),
                                Grid::make(3)->schema([
                                    ColorPicker::make('theme_primary_color')->label('Primary Brand Color')->required(),
                                    ColorPicker::make('theme_secondary_color')->label('Secondary Brand Color')->required(),
                                    ColorPicker::make('theme_accent_color')->label('Accent Brand Color')->required(),
                                ]),
                            ]),

                        Tab::make('Contacts & Social')
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('contact_email')->email()->label('Public Email'),
                                    TextInput::make('contact_phone')->label('Phone'),
                                    TextInput::make('contact_whatsapp')->label('WhatsApp Number'),
                                ]),
                                Grid::make(2)->schema([
                                    TextInput::make('contact_address_en')->label('Address (EN)'),
                                    TextInput::make('contact_address_bn')->label('Address (BN)'),
                                    TextInput::make('contact_hours_en')->label('Business Hours (EN)'),
                                    TextInput::make('contact_hours_bn')->label('Business Hours (BN)'),
                                    TextInput::make('contact_latitude')->label('Map Latitude'),
                                    TextInput::make('contact_longitude')->label('Map Longitude'),
                                ]),
                                TextInput::make('contact_map_embed_url')->label('Google Maps Embed URL (optional)')->url(),
                                Grid::make(2)->schema([
                                    TextInput::make('social_linkedin')->label('LinkedIn URL')->url(),
                                    TextInput::make('social_github')->label('GitHub URL')->url(),
                                    TextInput::make('social_x')->label('X (Twitter) URL')->url(),
                                    TextInput::make('social_facebook')->label('Facebook URL')->url(),
                                    TextInput::make('social_youtube')->label('YouTube URL')->url(),
                                ]),
                            ]),

                        Tab::make('Currency & Mail')
                            ->schema([
                                Grid::make(4)->schema([
                                    Select::make('currency_code')->label('Currency')->options([
                                        'USD' => 'USD ($)',
                                        'BDT' => 'BDT (৳)',
                                        'EUR' => 'EUR (€)',
                                        'GBP' => 'GBP (£)',
                                    ])->required(),
                                    TextInput::make('currency_symbol')->label('Currency Symbol')->required(),
                                    Select::make('currency_position')->label('Symbol Position')->options([
                                        'before' => 'Before ($100)',
                                        'after' => 'After (100 ৳)',
                                    ])->required(),
                                    TextInput::make('currency_tax_rate_percent')->label('Default Tax %')->numeric()->minValue(0)->maxValue(50),
                                ]),
                                Grid::make(3)->schema([
                                    TextInput::make('mail_from_name')->label('Mail From Name'),
                                    TextInput::make('mail_from_address')->email()->label('Mail From Address'),
                                    TextInput::make('mail_notification_email')->email()->label('Admin Notification Email'),
                                ]),
                                Select::make('languages_default')->label('Default Site Language')->options([
                                    'en' => 'English',
                                    'bn' => 'বাংলা (Bangla)',
                                ]),
                            ]),

                        Tab::make('AI Providers & Guardrails')
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('ai_provider')->label('Active AI Provider')->options([
                                        'openai' => 'OpenAI',
                                        'gemini' => 'Google Gemini',
                                    ])->required(),
                                    TextInput::make('ai_temperature')->label('Temperature')->numeric()->minValue(0)->maxValue(1)->step(0.1),
                                    TextInput::make('ai_openai_api_key')->label('OpenAI API Key (encrypted; leave blank to keep existing)')->password()->revealable(),
                                    TextInput::make('ai_openai_model')->label('OpenAI Model (e.g., gpt-4o-mini)'),
                                    TextInput::make('ai_gemini_api_key')->label('Gemini API Key (encrypted; leave blank to keep existing)')->password()->revealable(),
                                    TextInput::make('ai_gemini_model')->label('Gemini Model (e.g., gemini-2.0-flash)'),
                                    TextInput::make('ai_daily_spend_cap_usd')->label('Daily Spend Cap (USD)')->numeric()->minValue(0.1)->step(0.5),
                                    TextInput::make('ai_max_tokens_per_request')->label('Max Output Tokens / Request')->numeric()->minValue(64)->maxValue(4096),
                                    TextInput::make('ai_demo_rate_limit_per_min')->label('Public Demo Rate Limit (req/min/IP)')->numeric()->minValue(1)->maxValue(60),
                                ]),
                            ]),

                        Tab::make('Payments')
                            ->schema([
                                Toggle::make('payments_manual_enabled')->label('Enable Manual Bank / MFS Payments'),
                                Textarea::make('payments_manual_instructions')->label('Manual Payment Instructions')->rows(3),
                                Grid::make(2)->schema([
                                    Toggle::make('payments_stripe_enabled')->label('Enable Stripe'),
                                    TextInput::make('payments_stripe_public_key')->label('Stripe Publishable Key'),
                                    TextInput::make('payments_stripe_secret_key')->label('Stripe Secret Key (encrypted; blank to keep)')->password()->revealable(),
                                    TextInput::make('payments_stripe_webhook_secret')->label('Stripe Webhook Secret (encrypted; blank to keep)')->password()->revealable(),
                                ]),
                                Grid::make(2)->schema([
                                    Toggle::make('payments_sslcommerz_enabled')->label('Enable SSLCommerz'),
                                    Toggle::make('payments_sslcommerz_sandbox')->label('SSLCommerz Sandbox Mode'),
                                    TextInput::make('payments_sslcommerz_store_id')->label('SSLCommerz Store ID'),
                                    TextInput::make('payments_sslcommerz_store_password')->label('SSLCommerz Store Password (encrypted; blank to keep)')->password()->revealable(),
                                ]),
                            ]),

                        Tab::make('SEO & Maintenance')
                            ->schema([
                                TextInput::make('seo_meta_title_suffix')->label('Meta Title Suffix'),
                                Grid::make(2)->schema([
                                    Textarea::make('seo_default_desc_en')->label('Default Meta Description (EN)')->rows(2),
                                    Textarea::make('seo_default_desc_bn')->label('Default Meta Description (BN)')->rows(2),
                                ]),
                                Textarea::make('seo_robots_txt')->label('robots.txt Content')->rows(4),
                                Textarea::make('seo_llms_txt_intro')->label('llms.txt Introduction')->rows(3),
                                Toggle::make('maintenance_enabled')->label('Enable Public Maintenance Mode (Admins still have access)'),
                                Grid::make(2)->schema([
                                    Textarea::make('maintenance_message_en')->label('Maintenance Message (EN)')->rows(2),
                                    Textarea::make('maintenance_message_bn')->label('Maintenance Message (BN)')->rows(2),
                                ]),
                            ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $s = app(SettingsService::class);

        $s->set('brand.name', ['en' => $state['brand_name_en'], 'bn' => $state['brand_name_bn']], 'brand', 'json');
        $s->set('brand.tagline', ['en' => $state['brand_tagline_en'], 'bn' => $state['brand_tagline_bn']], 'brand', 'json');
        $s->set('brand.footer_note', ['en' => $state['brand_footer_en'], 'bn' => $state['brand_footer_bn']], 'brand', 'json');
        $s->set('brand.logo_light', $state['brand_logo_light'], 'brand');
        $s->set('brand.logo_dark', $state['brand_logo_dark'], 'brand');
        $s->set('brand.favicon', $state['brand_favicon'], 'brand');

        $s->set('theme.primary_color', $state['theme_primary_color'], 'theme', 'color');
        $s->set('theme.secondary_color', $state['theme_secondary_color'], 'theme', 'color');
        $s->set('theme.accent_color', $state['theme_accent_color'], 'theme', 'color');

        $s->set('contact.email', $state['contact_email'], 'contact');
        $s->set('contact.phone', $state['contact_phone'], 'contact');
        $s->set('contact.whatsapp', $state['contact_whatsapp'], 'contact');
        $s->set('contact.address', ['en' => $state['contact_address_en'], 'bn' => $state['contact_address_bn']], 'contact', 'json');
        $s->set('contact.hours', ['en' => $state['contact_hours_en'], 'bn' => $state['contact_hours_bn']], 'contact', 'json');
        $s->set('contact.map_embed_url', $state['contact_map_embed_url'], 'contact');
        $s->set('contact.latitude', $state['contact_latitude'], 'contact');
        $s->set('contact.longitude', $state['contact_longitude'], 'contact');

        $s->set('currency.code', $state['currency_code'], 'currency');
        $s->set('currency.symbol', $state['currency_symbol'], 'currency');
        $s->set('currency.position', $state['currency_position'], 'currency');
        $s->set('currency.tax_rate_percent', $state['currency_tax_rate_percent'] ?? 0, 'currency', 'float');

        $s->set('social.linkedin', $state['social_linkedin'], 'social');
        $s->set('social.github', $state['social_github'], 'social');
        $s->set('social.x', $state['social_x'], 'social');
        $s->set('social.facebook', $state['social_facebook'], 'social');
        $s->set('social.youtube', $state['social_youtube'], 'social');

        $s->set('mail.from_name', $state['mail_from_name'], 'mail');
        $s->set('mail.from_address', $state['mail_from_address'], 'mail');
        $s->set('mail.notification_email', $state['mail_notification_email'], 'mail');
        $s->set('languages.default', $state['languages_default'], 'languages');

        $s->set('ai.provider', $state['ai_provider'], 'ai');
        if (filled($state['ai_openai_api_key'] ?? null)) {
            $s->set('ai.openai_api_key', $state['ai_openai_api_key'], 'ai', 'string', true);
        }
        $s->set('ai.openai_model', $state['ai_openai_model'], 'ai');
        if (filled($state['ai_gemini_api_key'] ?? null)) {
            $s->set('ai.gemini_api_key', $state['ai_gemini_api_key'], 'ai', 'string', true);
        }
        $s->set('ai.gemini_model', $state['ai_gemini_model'], 'ai');
        $s->set('ai.daily_spend_cap_usd', $state['ai_daily_spend_cap_usd'], 'ai', 'float');
        $s->set('ai.max_tokens_per_request', $state['ai_max_tokens_per_request'], 'ai', 'integer');
        $s->set('ai.demo_rate_limit_per_min', $state['ai_demo_rate_limit_per_min'], 'ai', 'integer');
        $s->set('ai.temperature', $state['ai_temperature'], 'ai', 'float');

        $s->set('payments.manual_enabled', (bool) $state['payments_manual_enabled'], 'payments', 'boolean');
        $s->set('payments.manual_instructions', $state['payments_manual_instructions'], 'payments');
        $s->set('payments.stripe_enabled', (bool) $state['payments_stripe_enabled'], 'payments', 'boolean');
        $s->set('payments.stripe_public_key', $state['payments_stripe_public_key'], 'payments');
        if (filled($state['payments_stripe_secret_key'] ?? null)) {
            $s->set('payments.stripe_secret_key', $state['payments_stripe_secret_key'], 'payments', 'string', true);
        }
        if (filled($state['payments_stripe_webhook_secret'] ?? null)) {
            $s->set('payments.stripe_webhook_secret', $state['payments_stripe_webhook_secret'], 'payments', 'string', true);
        }
        $s->set('payments.sslcommerz_enabled', (bool) $state['payments_sslcommerz_enabled'], 'payments', 'boolean');
        $s->set('payments.sslcommerz_sandbox', (bool) $state['payments_sslcommerz_sandbox'], 'payments', 'boolean');
        $s->set('payments.sslcommerz_store_id', $state['payments_sslcommerz_store_id'], 'payments');
        if (filled($state['payments_sslcommerz_store_password'] ?? null)) {
            $s->set('payments.sslcommerz_store_password', $state['payments_sslcommerz_store_password'], 'payments', 'string', true);
        }

        $s->set('seo.meta_title_suffix', $state['seo_meta_title_suffix'], 'seo');
        $s->set('seo.default_description', ['en' => $state['seo_default_desc_en'], 'bn' => $state['seo_default_desc_bn']], 'seo', 'json');
        $s->set('seo.robots_txt', $state['seo_robots_txt'], 'seo');
        $s->set('seo.llms_txt_intro', $state['seo_llms_txt_intro'], 'seo');

        $s->set('maintenance.enabled', (bool) $state['maintenance_enabled'], 'maintenance', 'boolean');
        $s->set('maintenance.message', ['en' => $state['maintenance_message_en'], 'bn' => $state['maintenance_message_bn']], 'maintenance', 'json');

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
