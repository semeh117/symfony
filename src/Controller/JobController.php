<?php

namespace App\Controller;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Job;
use App\Entity\Image;
use App\Entity\Candidature;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\HttpFoundation\Request;
class JobController extends AbstractController
{
    #[Route('/job', name: 'app_job')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $job = new Job();
        $job->setType('Developpeur');
        $job->setCompany('SATORIPOP');
        $job->setDescription('LARAVEL');
        $job->setExpiresAt(new \DateTimeImmutable());
        $job->setEmail('Eya@gmail.com');
        $image = new Image();


        $image->setUrl('https://cdn.pixabay.com/photo/2015/10/30/10/03/gold-1013618_960_720.jpg');
        $image->setAlt('job de reves');
        $entityManager->persist($image);
        $job->setImage($image);
        //creation d'une candidature liee a l'offre d'emploi
        $candidature1 = new Candidature();
        $candidature2 = new Candidature();
        //remlir candidat 1
        $candidature1->setCandidat('Rhaiem');
        $candidature1->setContenu('formation symfony');
        $candidature1->setDate(new \DateTime());
        //remplir candidat 2    
        $candidature2->setCandidat('Salima');
        $candidature2->setContenu('formation symfony avancée');
        $candidature2->setDate(new \DateTime());
        //affecter un Job aux Candidats
        $candidature1->setJob($job);
        $candidature2->setJob($job);
        //persister les candidatures
        $entityManager->persist($candidature1);
        $entityManager->persist($candidature2);

        $entityManager->persist($job);
        $entityManager->flush();
        return $this->render('job/index.html.twig', [
            'id' => $job->getId(),
        ]);
    }
    #[Route('/job/{id}', name: 'job_show')]
    public function show(EntityManagerInterface $entityManager, $id)
    {
        $job = $entityManager->getRepository(Job::class)->find($id);
        $listCandidatures = $entityManager->getRepository(Candidature::class)
            ->findBy(['Job' => $job]);
        if (!$job) {
            throw $this->createNotFoundException(
                'No job found for id ' . $id
            );
        }

        return $this->render('job/show.html.twig', [
            'job' => $job,
            'listCandidatures' => $listCandidatures,
        ]);
    }
    #[Route('/showC/{id}', name: 'show_cand')]
    public function showC(EntityManagerInterface $entityManager, $id)
    {
        $candidat = $entityManager->getRepository(Candidature::class)->find($id);
        
        return $this->render('job/voir.html.twig', [
            'candidat' => $candidat
            
        ]);
    }
    #[Route("/Ajouter", name: "add_candidat")]
    public function ajouter_cand(Request $request, EntityManagerInterface $em)
    {
        $candidat = new Candidature();
        $fb = $this->createFormBuilder($candidat)
            ->add('candidat', TextType::class)
            ->add('contenu', TextType::class, array("label" => "your skills"))
            ->add('date', DateType::class)
            ->add('job', EntityType::class, [
                'class' => Job::class,
                'choice_label' => 'type',
            ])
            ->add('Valider', SubmitType::class);
        $form = $fb->getForm();
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $em->persist($candidat);
            $em->flush();
            return $this->redirectToRoute('home');
            //injection dans la base de données
        }

        return $this->render('job/ajouter.html.twig', ['f' => $form->createView()]);
    }

    #[Route("/add", name: "ajout_job")]
    public function ajouter2(Request $request, EntityManagerInterface $em)
    {
        $job = new Job();
        $form = $this->createForm("App\Form\JobType", $job);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $em->persist($job);
            $em->flush();
            return $this->redirectToRoute('home');
        }
        return $this->render(
            'job/ajouter.html.twig',
            ['f' => $form->createView()]
        );
    }

    #[Route("/", name: "home")]
    public function home(EntityManagerInterface $em)
    {
        $repo = $em->getRepository(Candidature::class);
        $lesCandidats = $repo->findAll();
        return $this->render(
            'job/home.html.twig',
            ['lesCandidats' => $lesCandidats]
        );
    }
    #[Route("/Liste", name: "home2")]
    public function home2(EntityManagerInterface $em)
    {
        $repo = $em->getRepository(Job::class);
        $lesjobs = $repo->findAll();
        return $this->render(
            'job/liste.html.twig',
            ['lesjobs' => $lesjobs]
        );
    }

    #[Route("/supp/{id}", name: "cand_delete")]
    public function delete(Request $request, $id, EntityManagerInterface $em): Response
    {
        $c = $em->getRepository(Candidature::class)
            ->find($id);
        if (!$c) {
            throw $this->createNotFoundException(
                'No job found for id ' . $id
            );
        }
        $entityManager = $em->remove($c);
        $em->flush();
        return $this->redirectToRoute('home');
    }

    #[Route('/editU/{id}', name: 'edit_user', methods: ['GET', 'POST'])]
    public function edit(Request $request, $id, EntityManagerInterface $em)
    {
        $candidat = new Candidature();
        $candidat = $em->getRepository(Candidature::class)->find($id);
        if (!$candidat) {
            throw $this->createNotFoundException(
                'No candidat found for id ' . $id
            );
        }
        $fb = $this->createFormBuilder($candidat)
            ->add('candidat', TextType::class)
            ->add('contenu', TextType::class, array("label" => "Your skills"))
            ->add('date', DateType::class)
            ->add('job', EntityType::class, [
                'class' => Job::class,
                'choice_label' => 'type',
            ])
            ->add('Valider', SubmitType::class);

        $form = $fb->getForm();
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $em->flush();
            return $this->redirectToRoute('home');
        }
        return $this->render(
            'job/ajouter.html.twig',
            ['f' => $form->createView()]
        );
    }
}