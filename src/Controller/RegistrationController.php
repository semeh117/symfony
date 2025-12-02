<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;  
use Symfony\Component\Routing\Annotation\Route;

class RegistrationController extends AbstractController
{
#[Route('/registration', name: 'app_registration')]
public function index(UserPasswordHasherInterface
$hashedPassword, EntityManagerInterface $entityManager,
Request $request): Response
{ // 1) build the form
$user = new User();
$form = $this->createForm("App\Form\UserType",$user);
$form->handleRequest($request);
if ($form->isSubmitted() && $form->isValid()) {
$plainPassword = $user->getPlainPassword();
if($plainPassword)
{


$hashedPassword = $hashedPassword ->hashPassword(
    $user,
$plainPassword
);
}
$user->setPassword($hashedPassword);
$entityManager->persist($user);
$entityManager->flush();

return $this->redirectToRoute('show',['id'=>$user->getId(),

]);
}
return $this->render('registration/form.html.twig',
[
'form' => $form->createView(),
]);
}
#[Route("/show/{id}", name:"show")]
public function show2(User $user)
{ return $this->render('registration/show.html.twig',[

'user'=>$user,
]);}
}