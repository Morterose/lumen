<?php

namespace App\Controller; // пространство имен

// Все контроллеры должны наследоваться от абстрактного контроллера.  
// Встраивание в цепочку пайплайна symfony, который идет от движка к представлениям.
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; 
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Client;

class MainController extends AbstractController // наследуемся от абстрактного контроллера
{
    // Эта инструкция в системе регистрирует маршрут. обслуживать маршрут будет экшн
    #[Route('/', name: 'homepage')] // маршрут и имя маршрута
    public function index(): Response
    {   
        
        $client1 = new Client()
            ->setName('John')
            ->setSurname('Doe')
            ->setAge(30)
            ->setCity('New York')
            ->setCountry('USA')
            ->setEmail('john.doe@example.com')
            ->setPhone('+1234567890');
        $client2 = new Client()
            ->setName('Jane')
            ->setSurname('Doe')
            ->setAge(25)
            ->setCity('Los Angeles')
            ->setCountry('USA')
            ->setEmail('jane.doe@example.com')
            ->setPhone('+1234567890');
        $clients = [$client1, $client2];
        
        return $this->render('main/homepage.html.twig', [
            'clients' => $clients,
         ]);//render По умолчанию смотрит в templates
    }
}

