<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    // Sample program data - kept for seeding purposes
    private function getHardcodedProgramsData()
    {
        return [
            '6200-beaa' => [
                'id' => 1,
                'slug' => '6200-beaa',
                'title' => '6200 BEAA - Bachelor Executive in Accounting Administration',
                'description' => 'Comprehensive executive program in accounting administration, designed for working professionals seeking advanced skills and professional certification.',
                'category' => 'Accounting',
                'type' => 'Executive',
                'level' => 'Bachelor',
                'duration' => '3 Years',
                'rating' => 4.8,
                'price' => 18000,
                'instructor' => 'Dr. Emily Watson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof4.jpeg',
                'certification' => 'Professional Certification',
                'start_date' => '2024-09-01',
                'end_date' => '2027-08-31',
                'content' => 'This comprehensive executive program in accounting administration is designed to provide working professionals with advanced skills in financial management, auditing, and strategic accounting practices. The program combines theoretical foundations with practical, real-world applications.',
                'learning_outcomes' => [
                    'Master advanced accounting principles and practices',
                    'Develop expertise in financial reporting and analysis',
                    'Understand regulatory compliance and auditing standards',
                    'Apply strategic accounting in business decision-making',
                    'Build professional portfolio showcasing expertise',
                    'Earn industry-recognized certification'
                ],
                'is_hardcoded' => true,
            ],
            '6120-bftb' => [
                'id' => 2,
                'slug' => '6120-bftb',
                'title' => '6120 BFTB - Bachelor Executive in Financial Technology & Digital Banking',
                'description' => 'Cutting-edge program combining financial technology and digital banking, preparing professionals for the future of finance.',
                'category' => 'Finance',
                'type' => 'Executive',
                'level' => 'Bachelor',
                'duration' => '3 Years',
                'rating' => 4.9,
                'price' => 20000,
                'instructor' => 'Prof. David Kim',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof5.jpg',
                'certification' => 'Professional Certification',
                'start_date' => '2024-09-01',
                'end_date' => '2027-08-31',
                'content' => 'This innovative program combines financial technology and digital banking to prepare professionals for the rapidly evolving financial services industry.',
                'learning_outcomes' => [
                    'Master fintech innovations and digital banking solutions',
                    'Understand blockchain and cryptocurrency applications',
                    'Develop skills in digital payment systems',
                    'Apply AI and machine learning in finance',
                    'Build expertise in regulatory technology (RegTech)',
                    'Earn industry-recognized certification'
                ],
                'is_hardcoded' => true,
            ],
            '7600-mafa' => [
                'id' => 3,
                'slug' => '7600-mafa',
                'title' => '7600 MAFA - Master Executive in Accounting Forensic Analysis + APU + DMU',
                'description' => 'Advanced forensic accounting program with APU and DMU partnerships, specializing in fraud detection and financial investigation.',
                'category' => 'Accounting',
                'type' => 'Executive',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.7,
                'price' => 25000,
                'instructor' => 'Dr. James Wilson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof6.jpg',
                'certification' => 'Professional Certification',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'Advanced forensic accounting program in partnership with APU and DMU, specializing in fraud detection, financial investigation, and litigation support.',
                'learning_outcomes' => [
                    'Master forensic accounting techniques and methodologies',
                    'Develop expertise in fraud detection and investigation',
                    'Understand legal aspects of financial crimes',
                    'Apply digital forensics in accounting investigations',
                    'Build professional portfolio in forensic accounting',
                    'Earn industry-recognized certification'
                ],
                'is_hardcoded' => true,
            ],
            'bachelor-executive-aca-ipa' => [
                'id' => 4,
                'slug' => 'bachelor-executive-aca-ipa',
                'title' => 'Bachelor Executive of Accounting & Financial Management – ACA + IPA',
                'description' => 'Comprehensive program combining accounting and financial management with ACA and IPA professional certifications.',
                'category' => 'Accounting',
                'type' => 'Executive',
                'level' => 'Bachelor',
                'duration' => '3 Years',
                'rating' => 4.8,
                'price' => 19000,
                'instructor' => 'Dr. Sarah Johnson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof4.jpeg',
                'certification' => 'ACA + IPA Certification',
                'start_date' => '2024-09-01',
                'end_date' => '2027-08-31',
                'content' => 'Comprehensive program combining accounting and financial management with dual professional certifications from ACA and IPA.',
                'learning_outcomes' => [
                    'Master accounting and financial management principles',
                    'Earn ACA professional certification',
                    'Earn IPA professional certification',
                    'Develop strategic financial management skills',
                    'Apply best practices in corporate finance',
                    'Build professional portfolio'
                ],
                'is_hardcoded' => true,
            ],
            'master-executive-islamic-finance' => [
                'id' => 5,
                'slug' => 'master-executive-islamic-finance',
                'title' => 'Master Executive in Islamic Finance & Banking - UUM',
                'description' => 'Specialized program in Islamic finance and banking principles, in partnership with UUM, covering Shariah-compliant financial practices.',
                'category' => 'Finance',
                'type' => 'Executive',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.9,
                'price' => 22000,
                'instructor' => 'Prof. Michael Chen',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof5.jpg',
                'certification' => 'Professional Certification',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'Specialized program in Islamic finance and banking principles, in partnership with UUM, covering Shariah-compliant financial practices and products.',
                'learning_outcomes' => [
                    'Master Islamic finance principles and Shariah compliance',
                    'Understand Islamic banking products and services',
                    'Develop expertise in Sukuk and Islamic capital markets',
                    'Apply Shariah governance in financial institutions',
                    'Build professional portfolio in Islamic finance',
                    'Earn industry-recognized certification'
                ],
                'is_hardcoded' => true,
            ],
            'master-accountancy-uptm' => [
                'id' => 6,
                'slug' => 'master-accountancy-uptm',
                'title' => 'Master of Accountancy - UPTM',
                'description' => 'MQA-accredited master\'s program in accountancy, providing advanced knowledge and skills in accounting principles and practices.',
                'category' => 'Accounting',
                'type' => 'MQA',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.6,
                'price' => 18000,
                'instructor' => 'Dr. James Wilson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof6.jpg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'MQA-accredited master\'s program in accountancy, providing advanced knowledge and skills in accounting principles, practices, and research.',
                'learning_outcomes' => [
                    'Master advanced accounting theory and practice',
                    'Develop research skills in accounting',
                    'Understand international accounting standards',
                    'Apply accounting principles in complex scenarios',
                    'Build professional portfolio',
                    'Earn MQA-accredited degree'
                ],
                'is_hardcoded' => true,
            ],
            'mba-accounting-putra' => [
                'id' => 7,
                'slug' => 'mba-accounting-putra',
                'title' => 'MBA Accounting - Putra Business School',
                'description' => 'MQA-accredited MBA program specializing in accounting, combining business management with advanced accounting expertise.',
                'category' => 'Accounting',
                'type' => 'MQA',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.7,
                'price' => 20000,
                'instructor' => 'Dr. Emily Watson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof4.jpeg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'MQA-accredited MBA program specializing in accounting, combining business management with advanced accounting expertise.',
                'learning_outcomes' => [
                    'Master business management principles',
                    'Develop advanced accounting expertise',
                    'Understand strategic financial management',
                    'Apply accounting in business decision-making',
                    'Build professional portfolio',
                    'Earn MQA-accredited MBA'
                ],
                'is_hardcoded' => true,
            ],
            'mba-finance-putra' => [
                'id' => 8,
                'slug' => 'mba-finance-putra',
                'title' => 'MBA Finance - Putra Business School',
                'description' => 'MQA-accredited MBA program specializing in finance, providing comprehensive knowledge in financial management and analysis.',
                'category' => 'Finance',
                'type' => 'MQA',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.8,
                'price' => 20000,
                'instructor' => 'Prof. David Kim',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof5.jpg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'MQA-accredited MBA program specializing in finance, providing comprehensive knowledge in financial management, analysis, and strategic planning.',
                'learning_outcomes' => [
                    'Master business management principles',
                    'Develop advanced finance expertise',
                    'Understand financial markets and instruments',
                    'Apply financial analysis in business strategy',
                    'Build professional portfolio',
                    'Earn MQA-accredited MBA'
                ],
                'is_hardcoded' => true,
            ],
            'master-accounting-syariah-usim' => [
                'id' => 9,
                'slug' => 'master-accounting-syariah-usim',
                'title' => 'Master of Accounting and Syariah Audit - USIM',
                'description' => 'MQA-accredited program combining accounting principles with Syariah audit practices, in partnership with USIM.',
                'category' => 'Accounting',
                'type' => 'MQA',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.7,
                'price' => 19000,
                'instructor' => 'Dr. Sarah Johnson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof6.jpg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'MQA-accredited program combining accounting principles with Syariah audit practices, in partnership with USIM.',
                'learning_outcomes' => [
                    'Master accounting principles and practices',
                    'Develop expertise in Syariah audit',
                    'Understand Islamic accounting standards',
                    'Apply Syariah compliance in auditing',
                    'Build professional portfolio',
                    'Earn MQA-accredited degree'
                ],
                'is_hardcoded' => true,
            ],
            'master-islamic-finance-banking-uum' => [
                'id' => 10,
                'slug' => 'master-islamic-finance-banking-uum',
                'title' => 'Master in Islamic Finance & Banking - UUM',
                'description' => 'MQA-accredited master\'s program in Islamic finance and banking, covering Shariah-compliant financial systems and practices.',
                'category' => 'Finance',
                'type' => 'MQA',
                'level' => 'Master',
                'duration' => '2 Years',
                'rating' => 4.8,
                'price' => 27000,
                'instructor' => 'Prof. Michael Chen',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof4.jpeg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'MQA-accredited master\'s program in Islamic finance and banking, covering Shariah-compliant financial systems and practices.',
                'learning_outcomes' => [
                    'Master Islamic finance principles and Shariah compliance',
                    'Understand Islamic banking products and services',
                    'Develop expertise in Sukuk and Islamic capital markets',
                    'Apply Shariah governance in financial institutions',
                    'Build professional portfolio in Islamic finance',
                    'Earn MQA-accredited degree'
                ],
                'is_hardcoded' => true,
            ],
            'phd-accounting-putra' => [
                'id' => 11,
                'slug' => 'phd-accounting-putra',
                'title' => 'PhD (Accounting) - Putra Business School',
                'description' => 'MQA-accredited doctoral program in accounting, providing advanced research opportunities in accounting theory and practice.',
                'category' => 'Accounting',
                'type' => 'MQA',
                'level' => 'PhD',
                'duration' => '3-4 Years',
                'rating' => 4.9,
                'price' => 35000,
                'instructor' => 'Dr. James Wilson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof5.jpg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2028-08-31',
                'content' => 'MQA-accredited doctoral program in accounting, providing advanced research opportunities in accounting theory and practice.',
                'learning_outcomes' => [
                    'Conduct advanced research in accounting theory',
                    'Develop expertise in accounting research methodologies',
                    'Contribute to accounting knowledge and practice',
                    'Apply research skills in academic and professional settings',
                    'Build professional portfolio in accounting research',
                    'Earn MQA-accredited PhD'
                ],
                'is_hardcoded' => true,
            ],
            'phd-finance-putra' => [
                'id' => 12,
                'slug' => 'phd-finance-putra',
                'title' => 'PhD (Finance) - Putra Business School',
                'description' => 'MQA-accredited doctoral program in finance, offering advanced research in financial theory and quantitative analysis.',
                'category' => 'Finance',
                'type' => 'MQA',
                'level' => 'PhD',
                'duration' => '3-4 Years',
                'rating' => 4.9,
                'price' => 35000,
                'instructor' => 'Dr. Sarah Johnson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof6.jpg',
                'certification' => 'MQA Accredited',
                'start_date' => '2024-09-01',
                'end_date' => '2028-08-31',
                'content' => 'MQA-accredited doctoral program in finance, offering advanced research in financial theory and quantitative analysis.',
                'learning_outcomes' => [
                    'Conduct advanced research in finance theory',
                    'Develop expertise in quantitative finance methods',
                    'Contribute to financial knowledge and practice',
                    'Apply research skills in academic and professional settings',
                    'Build professional portfolio in finance research',
                    'Earn MQA-accredited PhD'
                ],
                'is_hardcoded' => true,
            ],
            'caca-aca-malaysia' => [
                'id' => 13,
                'slug' => 'caca-aca-malaysia',
                'title' => 'CACA - ACA Malaysia',
                'description' => 'Chartered Accountant certification program accredited by ACA Malaysia, providing professional accounting qualifications.',
                'category' => 'Accounting',
                'type' => 'Certified',
                'level' => 'Professional',
                'duration' => '2-3 Years',
                'rating' => 4.8,
                'price' => 15000,
                'instructor' => 'Dr. Emily Watson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof4.jpeg',
                'certification' => 'ACA Malaysia Certified',
                'start_date' => '2024-09-01',
                'end_date' => '2027-08-31',
                'content' => 'Chartered Accountant certification program accredited by ACA Malaysia, providing professional accounting qualifications.',
                'learning_outcomes' => [
                    'Master professional accounting standards',
                    'Develop expertise in auditing and assurance',
                    'Understand Malaysian accounting regulations',
                    'Apply accounting principles in professional practice',
                    'Build professional portfolio',
                    'Earn ACA Malaysia certification'
                ],
                'is_hardcoded' => true,
            ],
            'acca-fia' => [
                'id' => 14,
                'slug' => 'acca-fia',
                'title' => 'ACCA-FIA',
                'description' => 'Foundation in Accountancy (FIA) program, the first step towards ACCA qualification, covering fundamental accounting principles.',
                'category' => 'Accounting',
                'type' => 'ACCA',
                'level' => 'Foundation',
                'duration' => '1-2 Years',
                'rating' => 4.7,
                'price' => 10000,
                'instructor' => 'Prof. David Kim',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof5.jpg',
                'certification' => 'ACCA FIA',
                'start_date' => '2024-09-01',
                'end_date' => '2026-08-31',
                'content' => 'Foundation in Accountancy (FIA) program, the first step towards ACCA qualification, covering fundamental accounting principles.',
                'learning_outcomes' => [
                    'Master fundamental accounting principles',
                    'Develop basic financial reporting skills',
                    'Understand business and finance basics',
                    'Prepare for ACCA professional qualification',
                    'Build foundation for accounting career',
                    'Earn ACCA FIA certification'
                ],
                'is_hardcoded' => true,
            ],
            'acca' => [
                'id' => 15,
                'slug' => 'acca',
                'title' => 'ACCA',
                'description' => 'Complete ACCA qualification program, preparing students for the Association of Chartered Certified Accountants professional certification.',
                'category' => 'Accounting',
                'type' => 'ACCA',
                'level' => 'Professional',
                'duration' => '3-4 Years',
                'rating' => 4.9,
                'price' => 18000,
                'instructor' => 'Dr. James Wilson',
                'instructor_company' => 'ASAF Faculty',
                'instructor_photo' => 'assets/prof6.jpg',
                'certification' => 'ACCA Certified',
                'start_date' => '2024-09-01',
                'end_date' => '2028-08-31',
                'content' => 'Complete ACCA qualification program, preparing students for the Association of Chartered Certified Accountants professional certification.',
                'learning_outcomes' => [
                    'Master all ACCA professional papers',
                    'Develop expertise in international accounting standards',
                    'Understand global financial reporting requirements',
                    'Apply accounting principles in international context',
                    'Build professional portfolio',
                    'Earn ACCA professional certification'
                ],
                'is_hardcoded' => true,
            ],
        ];
    }

    public function show($slug)
    {
        $program = Program::where('slug', $slug)->first();
        
        if (!$program) {
            abort(404, 'Program not found');
        }
        
        // Get related programs (same category, exclude current)
        $relatedPrograms = Program::where('category', $program->category)
            ->where('id', '!=', $program->id)
            ->take(3)
            ->get();

        // Get carousel programs (all programs from database, exclude current)
        // This matches the homepage behavior - shows all programs including admin-created ones
        $carouselPrograms = Program::where('id', '!=', $program->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Convert to array format for view compatibility
        $programArray = $program->toArray();
        $relatedProgramsArray = $relatedPrograms->map(function($p) {
            return $p->toArray();
        })->values()->toArray();
        $carouselProgramsArray = $carouselPrograms->map(function($p) {
            return $p->toArray();
        })->values()->toArray();

        return view('program-detail', [
            'program' => $programArray,
            'relatedPrograms' => $relatedProgramsArray,
            'carouselPrograms' => $carouselProgramsArray
        ]);
    }
}
