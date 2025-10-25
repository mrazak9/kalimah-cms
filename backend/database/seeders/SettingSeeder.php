<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Kalimah CMS',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Modern Content Management System',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'site_description',
                'value' => 'A powerful and flexible content management system built with Laravel and Vue.js',
                'group' => 'general',
                'type' => 'textarea',
            ],
            [
                'key' => 'admin_email',
                'value' => 'admin@kalimah.com',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'site_logo',
                'value' => '',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'site_favicon',
                'value' => '',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'site_email',
                'value' => 'admin@kalimah.com',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'timezone',
                'value' => 'UTC',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'language',
                'value' => 'en',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'date_format',
                'value' => 'Y-m-d',
                'group' => 'general',
                'type' => 'text',
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i:s',
                'group' => 'general',
                'type' => 'text',
            ],

            // SEO Settings
            [
                'key' => 'meta_title',
                'value' => 'Kalimah CMS - Content Management System',
                'group' => 'seo',
                'type' => 'text',
            ],
            [
                'key' => 'meta_description',
                'value' => 'Kalimah CMS is a modern content management system for building powerful websites.',
                'group' => 'seo',
                'type' => 'textarea',
            ],
            [
                'key' => 'meta_keywords',
                'value' => 'cms, content management, laravel, vue',
                'group' => 'seo',
                'type' => 'text',
            ],
            [
                'key' => 'og_image',
                'value' => '',
                'group' => 'seo',
                'type' => 'text',
            ],
            [
                'key' => 'google_analytics_id',
                'value' => '',
                'group' => 'seo',
                'type' => 'text',
            ],

            // Media Settings
            [
                'key' => 'max_upload_size',
                'value' => '10240',
                'group' => 'media',
                'type' => 'number',
            ],
            [
                'key' => 'allowed_image_types',
                'value' => json_encode(['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']),
                'group' => 'media',
                'type' => 'json',
            ],
            [
                'key' => 'allowed_document_types',
                'value' => json_encode(['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']),
                'group' => 'media',
                'type' => 'json',
            ],
            [
                'key' => 'image_quality',
                'value' => '85',
                'group' => 'media',
                'type' => 'number',
            ],
            [
                'key' => 'thumbnail_width',
                'value' => '300',
                'group' => 'media',
                'type' => 'number',
            ],
            [
                'key' => 'thumbnail_height',
                'value' => '300',
                'group' => 'media',
                'type' => 'number',
            ],

            // Email Settings
            [
                'key' => 'mail_driver',
                'value' => 'smtp',
                'group' => 'email',
                'type' => 'text',
            ],
            [
                'key' => 'mail_host',
                'value' => 'smtp.mailtrap.io',
                'group' => 'email',
                'type' => 'text',
            ],
            [
                'key' => 'mail_port',
                'value' => '2525',
                'group' => 'email',
                'type' => 'number',
            ],
            [
                'key' => 'mail_encryption',
                'value' => 'tls',
                'group' => 'email',
                'type' => 'text',
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'noreply@kalimah.com',
                'group' => 'email',
                'type' => 'text',
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'Kalimah CMS',
                'group' => 'email',
                'type' => 'text',
            ],

            // Content Settings
            [
                'key' => 'posts_per_page',
                'value' => '15',
                'group' => 'content',
                'type' => 'number',
            ],
            [
                'key' => 'enable_comments',
                'value' => '1',
                'group' => 'content',
                'type' => 'boolean',
            ],
            [
                'key' => 'auto_publish',
                'value' => '0',
                'group' => 'content',
                'type' => 'boolean',
            ],
            [
                'key' => 'default_post_status',
                'value' => 'draft',
                'group' => 'content',
                'type' => 'text',
            ],
            [
                'key' => 'enable_revisions',
                'value' => '1',
                'group' => 'content',
                'type' => 'boolean',
            ],

            // Social Media Settings
            [
                'key' => 'facebook_url',
                'value' => '',
                'group' => 'social',
                'type' => 'text',
            ],
            [
                'key' => 'twitter_url',
                'value' => '',
                'group' => 'social',
                'type' => 'text',
            ],
            [
                'key' => 'instagram_url',
                'value' => '',
                'group' => 'social',
                'type' => 'text',
            ],
            [
                'key' => 'linkedin_url',
                'value' => '',
                'group' => 'social',
                'type' => 'text',
            ],
            [
                'key' => 'youtube_url',
                'value' => '',
                'group' => 'social',
                'type' => 'text',
            ],

            // Security Settings
            [
                'key' => 'enable_registration',
                'value' => '0',
                'group' => 'security',
                'type' => 'boolean',
            ],
            [
                'key' => 'require_email_verification',
                'value' => '1',
                'group' => 'security',
                'type' => 'boolean',
            ],
            [
                'key' => 'session_lifetime',
                'value' => '120',
                'group' => 'security',
                'type' => 'number',
            ],
            [
                'key' => 'enable_2fa',
                'value' => '0',
                'group' => 'security',
                'type' => 'boolean',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
