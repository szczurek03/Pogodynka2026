<?php

namespace App\Controller;

use App\Form\TextInputType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class TextInputController extends AbstractController
{
    #[Route('/text/input', name: 'app_text_input')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(TextInputType::class, []);
        $form->handleRequest($request);

        $submitted = '';
        if ($form->isSubmitted()) {
            $data = $form->getData();
            $submitted = $data['text'] ?? '';
        }

        return $this->render('text_input/index.html.twig', [
            'form' => $form,
            'submitted' => $submitted
        ]);
    }
}
