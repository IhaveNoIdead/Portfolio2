<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Portfolio extends BaseController
{
        public function index()
    {
        return view('portfolio/home', [
            'title' => 'My Portfolio'
        ]);
    }

    public function about()
    {
        return view('portfolio/about', [
            'title' => 'About Me'
        ]);
    }

    
public function models()
{
    $projects = [
        [
            'name' => 'Lowpoly self-model',
            'category' => '3D MODELING',
            'description' => 'Self 3D model as a final project for the 3D modeling course.',
            'thumbnail' => null,
            'software' => 'Autodesk Maya',
            'model' => base_url('assets/models/Dennis.glb')
        ],
        [
            'name' => 'Isometric Room',
            'category' => '3D MODELING',
            'description' => 'Isometric room model created for a 3D modeling assignment.',
            'thumbnail' => null,
            'software' => 'Autodesk Maya',
            'model' => 'https://pub-7cfed13bafcf4246838b19209b0b39d0.r2.dev/Isoroom.glb'
        ],

    ];

    return view('portfolio/models', [
        'title' => '3D Models | My Portfolio',
        'projects' => $projects
    ]);
}



public function videos()
{
    $data['videos'] = [
        [
            'name' => 'Final Project for IT SPECIALIZATION 8 - GAME DESIGN 2',
            'category' => 'Game Development',
            'description' => 'A video of the game project.',
            'thumbnail' => 'assets/thumbnails/Game Project.png',
            'video' => '_-7OcFxHVSQ',
            'type' => 'youtube',
        ],
        [
            'name' => 'Game Trailer',
            'category' => 'Game Development',
            'description' => 'A gameplay trailer showcasing my group\'s capstone project.',
            'thumbnail' => 'assets/thumbnails/ShepHeard.png',
            'video' => 's7iXNNVc__Q',
            'type' => 'youtube',
        ],
        [
            'name' => 'Game Playthrough of Capstone Project',
            'category' => 'Game Development',
            'description' => 'A playthrough video of the capstone project.',
            'thumbnail' => 'assets/thumbnails/Playthrough.png',
            'video' => 'Zp9utL6Hgbw',
            'type' => 'youtube',
        ],
        [
            'name' => 'Animation Cycle',
            'category' => 'Animation',
            'description' => 'A video showing an animation cycle for my final project in 3D Animation.',
            'thumbnail' => 'assets/thumbnails/Animation Cycle.png',
            'video' => 'assets/videos/FIN_Lagumen_DennisJr-2.mp4',
            'type' => 'local',
        ],
        [
            'name' => 'Drossmound Animation',
            'category' => 'Animation',
            'description' => 'A video showing an animation for Drossmound, one of our bosses in the capstone project.',
            'thumbnail' => 'assets/thumbnails/drossmound.png',
            'video' => 'assets/videos/Dross Mound Animation.mp4',
            'type' => 'local',
        ],
        [
            'name' => 'Florampage Animation',
            'category' => 'Animation',
            'description' => 'A video showing an animation for Florampage, one of our bosses in the capstone project.',
            'thumbnail' => 'assets/thumbnails/Florampage.png',
            'video' => 'assets/videos/Florampage.mp4',
            'type' => 'local',
        ],
        [
            'name' => 'BagODrifto Animation',
            'category' => 'Animation',
            'description' => 'A video showing an animation for BagODrifto, one of our enemies in the capstone project.',
            'thumbnail' => 'assets/thumbnails/BagODrifto.png',
            'video' => 'assets/videos/BagODrifto.mp4',
            'type' => 'local',
        ],
        [
            'name' => 'BatteryX Animation',
            'category' => 'Animation',
            'description' => 'A video showing an animation for BatteryX, one of our enemies in the capstone project.',
            'thumbnail' => 'assets/thumbnails/batteryX.png',
            'video' => 'assets/videos/BatteryX.mp4',
            'type' => 'local',
        ],
        [
            'name' => 'Rigging Test',
            'category' => 'Video',
            'description' => 'A video showing a rigging test for a class activity in 3D Animation.',
            'thumbnail' => 'assets/thumbnails/Rig video.png',
            'video' => 'assets/videos/CA8_Lagumen_DennisJr.mp4',
            'type' => 'local',
        ],
        [
            'name' => 'Shape Blend Test',
            'category' => 'Video',
            'description' => 'A video showing a shape blend test for a class activity in 3D Animation.',
            'thumbnail' => 'assets/thumbnails/BlendShape.png',
            'video' => 'assets/videos/CA6_Lagumen_DennisJr-2.mp4',
            'type' => 'local',
        ],
    ];

    return view('portfolio/videos', $data);
}

}
