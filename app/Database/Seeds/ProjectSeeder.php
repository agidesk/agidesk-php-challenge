<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id'          => 1,
                'name'        => 'Summer Brand Refresh',
                'description' => 'Complete visual identity overhaul for the summer season, including logo variations, color palette updates, and brand guidelines documentation.',
                'status_id'   => 1,
            ],
            [
                'id'          => 2,
                'name'        => 'Product Launch — AuraFit Pro',
                'description' => 'Full-funnel campaign for the AuraFit Pro fitness tracker launch, spanning social media, influencer partnerships, and retail activations.',
                'status_id'   => 1,
            ],
            [
                'id'          => 3,
                'name'        => 'Annual Report 2025',
                'description' => 'Design and production of the corporate annual report, including infographics, copywriting, and print-ready layouts.',
                'status_id'   => 2,
            ],
            [
                'id'          => 4,
                'name'        => 'Social Media Revamp — GreenLeaf Organics',
                'description' => 'Restructure GreenLeaf Organics\' social presence across Instagram, TikTok, and Pinterest with new content pillars and posting cadence.',
                'status_id'   => 1,
            ],
            [
                'id'          => 5,
                'name'        => 'Holiday Email Campaign',
                'description' => 'Multi-touch email marketing campaign for the holiday season, including segmentation strategy, template design, and A/B testing.',
                'status_id'   => 2,
            ],
            [
                'id'          => 6,
                'name'        => 'Trade Show — ExpoTech 2025',
                'description' => 'End-to-end trade show presence for ExpoTech 2025, covering booth design, promotional materials, and lead capture strategy.',
                'status_id'   => 3,
            ],
            [
                'id'          => 7,
                'name'        => 'Podcast Series — Behind the Brand',
                'description' => 'Launch a branded podcast series featuring interviews with industry leaders and behind-the-scenes content from partner brands.',
                'status_id'   => 1,
            ],
            [
                'id'          => 8,
                'name'        => 'SEO & Content Strategy — UrbanNest Realty',
                'description' => 'Long-term SEO and content marketing engagement for UrbanNest Realty, including keyword research, blog content, and technical audits.',
                'status_id'   => 1,
            ],
            [
                'id'          => 9,
                'name'        => 'Video Ad Campaign — FreshBrew Coffee',
                'description' => 'Produce a series of short-form video ads for FreshBrew Coffee targeting social media and streaming platforms.',
                'status_id'   => 2,
            ],
            [
                'id'          => 10,
                'name'        => 'Website Redesign — Velora Fashion',
                'description' => 'Full website redesign for Velora Fashion, including UX research, wireframing, visual design, and development handoff.',
                'status_id'   => 1,
            ],
        ];

        $this->db->table('projects')->insertBatch($data);
    }
}
