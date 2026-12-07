<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Education;
use App\Models\Experience;
use App\Models\GalleryFolder;
use App\Models\GalleryItem;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        Model::withoutEvents(function () {
            // 1. Profile
            Profile::firstOrCreate(
                ['email' => 'gai.dev.official@gmail.com'],
                [
                    'name' => 'Gilbert Asare',
                    'tagline' => 'Software Engineer & AWS Certified Cloud Practitioner',
                    'badge_text' => 'AWS Cloud Practitioner',
                    'bio' => "I'm Gilbert Asare, a Software Engineering student at Ghana Communication Technology University and an AWS Certified Cloud Practitioner.\n\nI build scalable backend APIs, cross-platform web & mobile applications, and resilient AWS cloud architectures.",
                    'phone' => '+233 (59) 921-5326',
                    'location' => 'Accra, Ghana',
                    'education_name' => 'BSc. Software Engineering — GCTU',
                    'stat_projects' => 18,
                    'stat_clients' => 12,
                    'stat_years' => 3,
                    'stat_technologies' => 14,
                    'social_links' => [
                        'linkedin' => 'https://linkedin.com',
                        'github' => 'https://github.com/gai-devhub',
                        'twitter' => 'https://twitter.com',
                        'instagram' => 'https://instagram.com',
                        'whatsapp' => 'https://wa.me/233599215326',
                    ],
                    'contact_info' => [
                        'whatsapp' => '+233 (59) 921-5326',
                        'availability_hours' => 'Mon–Fri, 9 AM – 6 PM GMT',
                        'office_address' => "Tesano, GCTU Campus\nAccra, Ghana",
                        'work_modes' => 'Remote, Hybrid, On-site',
                    ],
                ]
            );

            // 2. Skills (Backend, Mobile & Web, Cloud & DevOps)
            $skills = [
                ['name' => 'Python', 'category' => 'Backend & Systems', 'percentage' => 90, 'sort_order' => 1, 'is_active' => true],
                ['name' => 'PHP / Laravel', 'category' => 'Backend & Systems', 'percentage' => 94, 'sort_order' => 2, 'is_active' => true],
                ['name' => 'Node.js', 'category' => 'Backend & Systems', 'percentage' => 85, 'sort_order' => 3, 'is_active' => true],
                ['name' => 'C++', 'category' => 'Backend & Systems', 'percentage' => 80, 'sort_order' => 4, 'is_active' => true],
                ['name' => 'PostgreSQL', 'category' => 'Backend & Systems', 'percentage' => 88, 'sort_order' => 5, 'is_active' => true],
                ['name' => 'React & Next.js', 'category' => 'Mobile & Web', 'percentage' => 86, 'sort_order' => 6, 'is_active' => true],
                ['name' => 'Flutter / Mobile UI', 'category' => 'Mobile & Web', 'percentage' => 82, 'sort_order' => 7, 'is_active' => true],
                ['name' => 'Tailwind CSS', 'category' => 'Mobile & Web', 'percentage' => 92, 'sort_order' => 8, 'is_active' => true],
                ['name' => 'AWS (EC2, S3, IAM, RDS)', 'category' => 'Cloud & DevOps', 'percentage' => 88, 'sort_order' => 9, 'is_active' => true],
                ['name' => 'Docker & CI/CD', 'category' => 'Cloud & DevOps', 'percentage' => 82, 'sort_order' => 10, 'is_active' => true],
            ];
            foreach ($skills as $skill) {
                Skill::firstOrCreate(['name' => $skill['name']], $skill);
            }

            // 3. Projects
            $projects = [
                [
                    'title' => 'Cloud-Native Portfolio & AI Digest Platform',
                    'slug' => 'cloud-native-portfolio-ai-digest',
                    'description' => 'Full-stack Laravel 12 & PostgreSQL portfolio featuring an autonomous weekly AI tech news agent, S3/public media storage, and 2-step passcode admin security.',
                    'category' => 'web',
                    'tags' => ['Laravel 12', 'PostgreSQL', 'AWS S3', 'Gemini AI'],
                    'image_url' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1000&q=80',
                    'project_url' => 'https://github.com/gai-devhub/G-Asare',
                    'github_url' => 'https://github.com/gai-devhub/G-Asare',
                    'sort_order' => 1,
                    'is_active' => true,
                    'is_featured' => true,
                ],
                [
                    'title' => 'Serverless Inventory & Order API',
                    'slug' => 'serverless-inventory-order-api',
                    'description' => 'High-throughput REST API built with Python & FastAPI, backed by PostgreSQL RDS and automated IAM least-privilege roles.',
                    'category' => 'backend',
                    'tags' => ['Python', 'FastAPI', 'AWS RDS', 'Docker'],
                    'image_url' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1000&q=80',
                    'project_url' => 'https://github.com/gai-devhub',
                    'github_url' => 'https://github.com/gai-devhub',
                    'sort_order' => 2,
                    'is_active' => true,
                    'is_featured' => false,
                ],
                [
                    'title' => 'Campus Transit Mobile & Web Tracker',
                    'slug' => 'campus-transit-tracker',
                    'description' => 'Cross-platform mobile and web companion app for real-time shuttle tracking with Node.js WebSockets and clean responsive UI.',
                    'category' => 'mobile',
                    'tags' => ['React', 'Node.js', 'WebSockets', 'Mobile UI'],
                    'image_url' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=1000&q=80',
                    'project_url' => 'https://github.com/gai-devhub',
                    'github_url' => 'https://github.com/gai-devhub',
                    'sort_order' => 3,
                    'is_active' => true,
                    'is_featured' => false,
                ],
                [
                    'title' => 'Multi-AZ AWS Infrastructure Blueprint',
                    'slug' => 'multi-az-aws-blueprint',
                    'description' => 'Highly available VPC, ALB, EC2 Auto Scaling, and S3 static asset architecture designed for cost-optimized production workloads.',
                    'category' => 'cloud',
                    'tags' => ['AWS EC2', 'VPC', 'IAM', 'CloudWatch'],
                    'image_url' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1000&q=80',
                    'project_url' => 'https://github.com/gai-devhub',
                    'github_url' => 'https://github.com/gai-devhub',
                    'sort_order' => 4,
                    'is_active' => true,
                    'is_featured' => false,
                ],
            ];
            foreach ($projects as $project) {
                Project::firstOrCreate(['slug' => $project['slug']], $project);
            }

            // 4. Work Experience / Journey
            $experiences = [
                [
                    'role' => 'Software & Cloud Engineering Intern',
                    'company' => 'GAI Systems Lab',
                    'date_from' => '2025',
                    'date_to' => 'Present',
                    'description' => 'Architecting Laravel & Python backend services, configuring PostgreSQL databases, and deploying cloud-ready workloads on AWS.',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'role' => 'Full-Stack Web Developer (Freelance)',
                    'company' => 'Independent',
                    'date_from' => '2024',
                    'date_to' => '2025',
                    'description' => 'Built responsive web applications, custom admin dashboards, and RESTful APIs using PHP, Laravel, Node.js, and modern frontend stacks.',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
            ];
            foreach ($experiences as $exp) {
                Experience::firstOrCreate(['role' => $exp['role'], 'company' => $exp['company']], $exp);
            }

            // 5. Education
            $educations = [
                [
                    'degree' => 'BSc. Software Engineering',
                    'institution' => 'Ghana Communication Technology University (GCTU)',
                    'date_from' => '2023',
                    'date_to' => '2027 (Expected)',
                    'description' => 'Focused on algorithms, data structures, C++ systems programming, software architecture, and distributed cloud systems.',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
            ];
            foreach ($educations as $edu) {
                Education::firstOrCreate(['degree' => $edu['degree'], 'institution' => $edu['institution']], $edu);
            }

            // 6. Certifications
            $certifications = [
                [
                    'name' => 'AWS Certified Cloud Practitioner',
                    'issuer' => 'Amazon Web Services (AWS)',
                    'year' => '2025',
                    'icon' => 'fab fa-aws',
                    'credential_url' => 'https://aws.amazon.com/certification/',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'name' => 'AWS Solutions Architect – Associate (In Progress)',
                    'issuer' => 'Amazon Web Services (AWS)',
                    'year' => '2026',
                    'icon' => 'fas fa-cloud',
                    'credential_url' => 'https://aws.amazon.com/certification/',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
            ];
            foreach ($certifications as $cert) {
                Certification::firstOrCreate(['name' => $cert['name']], $cert);
            }

            // 8. Documents
            $documents = [
                [
                    'title' => 'Gilbert Asare — Software & Cloud Resume',
                    'description' => 'Updated CV covering software engineering, backend APIs, and AWS cloud competencies.',
                    'icon' => 'fas fa-file-pdf',
                    'file_path' => 'images/gilly.jpeg',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'AWS Cloud Practitioner Credential Summary',
                    'description' => 'Overview of verified AWS Cloud Practitioner domains and hands-on labs.',
                    'icon' => 'fas fa-file-alt',
                    'file_path' => 'images/cloud.png',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
            ];
            foreach ($documents as $doc) {
                Document::firstOrCreate(['title' => $doc['title']], $doc);
            }

            // 9. Gallery Folders & Items
            $folders = [
                [
                    'name' => 'Cloud & Architecture Diagrams',
                    'category' => 'Cloud',
                    'description' => 'AWS infrastructure layouts and high-availability system blueprints.',
                    'cover_image_url' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=900&q=80',
                    'is_active' => true,
                ],
                [
                    'name' => 'Web & Mobile Interfaces',
                    'category' => 'Mobile & Web',
                    'description' => 'Clean responsive dashboards and cross-platform UI builds.',
                    'cover_image_url' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=900&q=80',
                    'is_active' => true,
                ],
                [
                    'name' => 'Backend & Server Engineering',
                    'category' => 'Backend',
                    'description' => 'API tooling, terminal workflows, and PostgreSQL optimization.',
                    'cover_image_url' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=900&q=80',
                    'is_active' => true,
                ],
            ];
            foreach ($folders as $folderData) {
                $folder = GalleryFolder::firstOrCreate(['name' => $folderData['name']], $folderData);

                GalleryItem::firstOrCreate(
                    ['title' => $folder->name . ' Showcase'],
                    [
                        'description' => $folder->description,
                        'category' => $folder->category,
                        'image_url' => $folder->cover_image_url,
                        'gallery_folder_id' => $folder->id,
                        'sort_order' => 1,
                        'is_active' => true,
                    ]
                );
            }

            // 10. Blog Posts
            $posts = [
                [
                    'title' => 'Designing Resilient APIs with Laravel 12 & PostgreSQL',
                    'slug' => 'designing-resilient-apis-laravel-12-postgresql',
                    'category' => 'Backend Engineering',
                    'excerpt' => 'Practical patterns for indexing, caching, and handling high-concurrency workloads cleanly in Laravel and PostgreSQL.',
                    'content' => '<h2>Why Architecture Matters</h2><p>Building APIs that stay fast under load comes down to composite database indexes, smart caching, and avoiding N+1 queries.</p><ul><li>Use composite indexes on filtered columns</li><li>Cache read-heavy configuration maps</li><li>Paginate public endpoints</li></ul>',
                    'image_path' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1000&q=80',
                    'published_at' => now()->subDays(1),
                    'sort_order' => 1,
                    'is_active' => true,
                    'author_name' => 'Gilbert Asare',
                    'author_image_path' => 'images/gilly.jpeg',
                ],
                [
                    'title' => 'AWS Cloud Practitioner to Solutions Architect: Key Lessons',
                    'slug' => 'aws-cloud-practitioner-to-solutions-architect',
                    'category' => 'Cloud Architecture',
                    'excerpt' => 'How least-privilege IAM, S3 durability, and Multi-AZ RDS deployments shape modern cloud applications.',
                    'content' => '<h2>Thinking in Cloud Building Blocks</h2><p>Moving from foundational cloud concepts to architecture means designing for failure, security isolation, and cost optimization from day one.</p>',
                    'image_path' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1000&q=80',
                    'published_at' => now()->subDays(4),
                    'sort_order' => 2,
                    'is_active' => true,
                    'author_name' => 'Gilbert Asare',
                    'author_image_path' => 'images/gilly.jpeg',
                ],
                [
                    'title' => 'Choosing Between Python, PHP, C++, and Node.js',
                    'slug' => 'choosing-between-python-php-cpp-nodejs',
                    'category' => 'Software Engineering',
                    'excerpt' => 'Matching the right backend language to the problem—from rapid web delivery to systems-level performance.',
                    'content' => '<h2>Right Tool for the Job</h2><p>Each language shines in different contexts: Laravel/PHP for rapid full-stack delivery, Python for automation and AI, Node.js for real-time I/O, and C++ for raw compute.</p>',
                    'image_path' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1000&q=80',
                    'published_at' => now()->subDays(7),
                    'sort_order' => 3,
                    'is_active' => true,
                    'author_name' => 'Gilbert Asare',
                    'author_image_path' => 'images/gilly.jpeg',
                ],
            ];
            foreach ($posts as $post) {
                BlogPost::firstOrCreate(['slug' => $post['slug']], $post);
            }

            // 11. Sample Admin Inbox Message & Subscriber
            ContactMessage::firstOrCreate(
                ['email' => 'recruiter@cloudlabs.example', 'subject' => 'Cloud Engineering Collaboration'],
                [
                    'name' => 'Kwame Mensah',
                    'message' => 'Hi Gilbert, loved your portfolio and AWS work. Let us connect about an upcoming cloud project.',
                    'folder' => 'inbox',
                ]
            );

            Subscriber::firstOrCreate(['email' => 'reader@example.com'], ['is_active' => true]);
        });
    }
}
