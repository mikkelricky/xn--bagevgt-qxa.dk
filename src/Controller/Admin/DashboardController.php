<?php

namespace App\Controller\Admin;

use App\Entity\Item;
use App\Entity\MassUnit;
use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\CrudUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;

class DashboardController extends AbstractDashboardController
{
    /**
     * @Route("/admin", name="admin")
     */
    public function index(): Response
    {
        $routeBuilder = $this->get(CrudUrlGenerator::class)->build();

        return $this->redirect($routeBuilder->setController(ItemCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle($this->getParameter('site_title'));
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToCrud('Items', 'fa fa-list', Item::class);
        yield MenuItem::linkToCrud('Measurements', 'fa fa-list', Measurement::class);
        yield MenuItem::linkToCrud('Volume units', 'fa fa-list', VolumeUnit::class);
        yield MenuItem::linkToCrud('Mass units', 'fa fa-list', MassUnit::class);
        yield MenuItem::linktoRoute('App', 'fa fa-home', 'default');
    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        return parent::configureUserMenu($user)
            ->setMenuItems([
                // Remove the logout menu item (cf. https://symfony.com/doc/current/bundles/EasyAdminBundle/dashboards.html).
            ]);
    }
}
