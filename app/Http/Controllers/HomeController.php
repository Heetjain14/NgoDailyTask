<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index(): View
    {
        // Sample data for home page sections
        $data = [
            'programCards' => [
                [
                    'id' => 1,
                    'title' => 'Education Initiative',
                    'description' => 'Empowering children through quality education and skill development',
                    'icon' => '📚',
                    'color' => 'blue'
                ],
                [
                    'id' => 2,
                    'title' => 'Healthcare Program',
                    'description' => 'Providing accessible healthcare services to rural communities',
                    'icon' => '⚕️',
                    'color' => 'green'
                ],
                [
                    'id' => 3,
                    'title' => 'Environmental Conservation',
                    'description' => 'Building a sustainable future through environmental initiatives',
                    'icon' => '🌱',
                    'color' => 'teal'
                ],
                [
                    'id' => 4,
                    'title' => 'Women Empowerment',
                    'description' => 'Supporting women through skill training and economic opportunities',
                    'icon' => '👩‍💼',
                    'color' => 'pink'
                ]
            ],
            'impactStats' => [
                ['number' => '50K+', 'label' => 'Lives Impacted'],
                ['number' => '200+', 'label' => 'Villages Reached'],
                ['number' => '5000+', 'label' => 'Children Educated'],
                ['number' => '1000+', 'label' => 'Women Trained']
            ],
            'sdgGoals' => [
                ['number' => 1, 'title' => 'No Poverty'],
                ['number' => 3, 'title' => 'Good Health'],
                ['number' => 4, 'title' => 'Quality Education'],
                ['number' => 5, 'title' => 'Gender Equality'],
                ['number' => 10, 'title' => 'Reduced Inequality'],
                ['number' => 13, 'title' => 'Climate Action'],
                ['number' => 15, 'title' => 'Life on Land'],
                ['number' => 17, 'title' => 'Partnerships']
            ],
            'testimonials' => [
                [
                    'name' => 'Ramesh Kumar',
                    'role' => 'Student',
                    'content' => 'This NGO transformed my life by providing quality education. Now I aim to become an engineer.',
                    'image' => 'https://via.placeholder.com/80'
                ],
                [
                    'name' => 'Priya Singh',
                    'role' => 'Beneficiary',
                    'content' => 'The healthcare program saved my life. Grateful for the dedicated team working for our village.',
                    'image' => 'https://via.placeholder.com/80'
                ],
                [
                    'name' => 'Rajesh Patel',
                    'role' => 'Farmer',
                    'content' => 'Through environmental initiatives, we learned sustainable farming practices that increased our yield.',
                    'image' => 'https://via.placeholder.com/80'
                ]
            ],
            'upcomingEvents' => [
                [
                    'title' => 'Health Camp',
                    'date' => '2026-04-15',
                    'location' => 'Village Narsingh, Rajasthan',
                    'image' => 'https://via.placeholder.com/300x200'
                ],
                [
                    'title' => 'Education Workshop',
                    'date' => '2026-04-20',
                    'location' => 'Urban Learning Center',
                    'image' => 'https://via.placeholder.com/300x200'
                ],
                [
                    'title' => 'Environmental Drive',
                    'date' => '2026-04-25',
                    'location' => 'Forest Conservation Area',
                    'image' => 'https://via.placeholder.com/300x200'
                ]
            ],
            'footprintStats' => [
                ['number' => '45', 'label' => 'Districts'],
                ['number' => '350+', 'label' => 'Villages'],
                ['number' => '500+', 'label' => 'Projects'],
                ['number' => '1200+', 'label' => 'Volunteers']
            ],
            'mapLocations' => [
                ['city' => 'Rajasthan', 'impact' => '1500+ beneficiaries'],
                ['city' => 'Uttar Pradesh', 'impact' => '1200+ beneficiaries'],
                ['city' => 'Bihar', 'impact' => '1000+ beneficiaries']
            ]
        ];

        return view('home.index', $data);
    }
}
