<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    public $test;

    public function __construct()
    {
        $this->test = 3;
    }

    #[Route('/', name: 'app_main')]
    public function index(Request $request): Response
    {
        return $this->render('main/index.html.twig', [
            'controller_name' => 'MainController',
            'test' => $this->test,
        ]);
    }
}
