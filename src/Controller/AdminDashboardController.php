<?php

namespace App\Controller;

use App\Repository\ClientRepository;
use App\Repository\UserRepository;
use App\Repository\CommandeRepository;
use App\Repository\PlatRepository;
use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminDashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'admin_dashboard')]
    public function index(
        ClientRepository $clientRepository,
        CommandeRepository $commandeRepository,
        PlatRepository $platRepository,
        ReservationRepository $reservationRepository,
        UserRepository $userRepository,
    ): Response {
        $user = $this->getUser();

        // Get statistics
        $totalClients = count($clientRepository->findAll());
        $totalCommandes = count($commandeRepository->findAll());
        $totalPlats = count($platRepository->findAll());
        $totalReservations = count($reservationRepository->findAll());
        $totalUsers = count($userRepository->findAll());

        // Count clients by gender
        $clients = $clientRepository->findAll();
        $hommes = 0;
        $femmes = 0;
        $autres = 0;

        foreach ($clients as $client) {
            if ($client->getGener() === 'M') {
                $hommes++;
            } elseif ($client->getGener() === 'F') {
                $femmes++;
            } else {
                $autres++;
            }
        }

        // Get recent orders (last 5)
        $recentCommandes = $commandeRepository->findBy([], ['id' => 'DESC'], 5);

        // Get recent reservations (last 5)
        $recentReservations = $reservationRepository->findBy([], ['id' => 'DESC'], 5);

        $stats = [
            'clients' => $totalClients,
            'commandes' => $totalCommandes,
            'plats' => $totalPlats,
            'reservations' => $totalReservations,
            'users' => $totalUsers,
            'hommes' => $hommes,
            'femmes' => $femmes,
            'autres' => $autres,
        ];

        return $this->render('admin/dashboard/index.html.twig', [
            'user' => $user,
            'stats' => $stats,
            'recentCommandes' => $recentCommandes,
            'recentReservations' => $recentReservations,
        ]);
    }
}
