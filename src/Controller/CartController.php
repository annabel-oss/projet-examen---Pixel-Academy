<?php

namespace App\Controller;

use App\Entity\Course;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartService $cart): Response
    {
        return $this->render('cart/index.html.twig', [
            'courses' => $cart->getCourses(),
            'total' => $cart->getTotal(),
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(Course $course, CartService $cart): Response
    {
        // On ne peut pas acheter une formation masquée
        if (!$course->isPublished()) {
            throw $this->createNotFoundException();
        }

        $cart->add($course->getId());
        $this->addFlash('success', 'La formation a été ajoutée à ton panier.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(Course $course, CartService $cart): Response
    {
        $cart->remove($course->getId());
        $this->addFlash('success', 'La formation a été retirée de ton panier.');

        return $this->redirectToRoute('app_cart');
    }
    #[Route('/cart/validate', name: 'app_cart_validate', methods: ['POST'])]
    public function validate(
        CartService $cart,
        ReservationRepository $reservations,
        EntityManagerInterface $em
    ): Response {
        $courses = $cart->getCourses();

        if ($courses === []) {
            $this->addFlash('error', 'Ton panier est vide.');

            return $this->redirectToRoute('app_cart');
        }

        $user = $this->getUser();
        $count = 0;

        foreach ($courses as $course) {
            // Déjà inscrit à ce cours, suivant
            if ($reservations->findOneBy(['user' => $user, 'course' => $course])) {
                continue;
            }

            $reservation = new Reservation();
            $reservation->setUser($user);
            $reservation->setCourse($course);
            $reservation->setPrice($course->getPrice());   // on garde le prix du jour

            $em->persist($reservation);
            $count++;
        }

        $em->flush();      // enregistre toutes les inscriptions d'un coup
        $cart->clear();    // le panier est vide

        $this->addFlash('success', sprintf('Inscription validée pour %d formation(s) !', $count));

        return $this->redirectToRoute('app_profil_user');
    }
}
