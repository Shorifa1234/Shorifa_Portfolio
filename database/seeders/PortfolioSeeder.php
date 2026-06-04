<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Project;
use App\Models\Skill;

class PortfolioSeeder extends Seeder
{
    public function run()
    {
        Service::truncate();
        Project::truncate();
        Skill::truncate();

        $services = [
            ['icon' => 'robot',              'title' => 'AI Workflow Automation',       'description' => 'Design and deploy end-to-end AI pipelines that automate data collection, processing, and decision-making workflows.'],
            ['icon' => 'screwdriver-wrench', 'title' => 'Web Scraping & Data Extraction','description' => 'Build robust scrapers and data extraction tools using Python, Selenium, and Playwright to feed your AI pipelines.'],
            ['icon' => 'brain',              'title' => 'LLM Integration',              'description' => 'Integrate large language models (GPT, Claude, Gemini) into your products for intelligent automation and content generation.'],
            ['icon' => 'chart-line',         'title' => 'Business Process Automation',  'description' => 'Map, analyze, and automate repetitive business processes — saving time, reducing errors, and cutting operational costs.'],
            ['icon' => 'database',           'title' => 'Data Pipeline Engineering',    'description' => 'Build scalable ETL pipelines that collect, clean, transform, and deliver data where your business needs it.'],
            ['icon' => 'plug',               'title' => 'API & Integration Development','description' => 'Connect your tools and platforms through custom API integrations, webhooks, and automation middleware.'],
        ];

        foreach ($services as $i => $s) {
            Service::create(array_merge($s, ['sort_order' => $i + 1]));
        }

        $projects = [
            ['title' => 'AI Data Scraper',         'description' => 'Automated data extraction system using Python and AI to scrape, clean, and structure web data at scale.',               'link' => 'https://github.com/shorifa1234', 'tags' => 'Python, AI, Scrapy'],
            ['title' => 'LLM Workflow Automation', 'description' => 'n8n-based workflow that connects GPT-4 to business tools for automated content generation and data processing.',         'link' => 'https://github.com/shorifa1234', 'tags' => 'n8n, OpenAI, API'],
            ['title' => 'Laravel Portfolio CMS',   'description' => 'A full-stack portfolio and project management system built with Laravel, featuring dynamic content management.',          'link' => 'https://github.com/shorifa1234', 'tags' => 'Laravel, PHP, MySQL'],
        ];

        foreach ($projects as $i => $p) {
            Project::create(array_merge($p, ['sort_order' => $i + 1]));
        }

        $skills = ['Python', 'Laravel / PHP', 'n8n', 'Make (Integromat)', 'OpenAI API', 'Claude API',
                   'Selenium', 'Playwright', 'Scrapy', 'FastAPI', 'MySQL', 'PostgreSQL',
                   'REST APIs', 'Webhooks', 'Docker', 'GitHub Actions'];

        foreach ($skills as $i => $name) {
            Skill::create(['name' => $name, 'sort_order' => $i + 1]);
        }
    }
}
