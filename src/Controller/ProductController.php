<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->redirectToRoute('product_index');
    }

    #[Route('/products', name: 'product_index', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $productRepository->findAllWithWarehouse(),
        ]);
    }

    #[Route('/products/new', name: 'product_new', methods: ['GET'])]
    public function new(WarehouseRepository $warehouseRepository): Response
    {
        return $this->render('product/new.html.twig', [
            'warehouses' => $warehouseRepository->findAll(),
            'error' => null,
        ]);
    }

    #[Route('/products/new', name: 'product_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        WarehouseRepository $warehouseRepository,
    ): Response {
        if (!$this->isCsrfTokenValid('product_new', (string) $request->request->get('_token', ''))) {
            throw $this->createAccessDeniedException('Неверный токен формы.');
        }

        $name = trim((string) $request->request->get('name', ''));
        $description = trim((string) $request->request->get('description', ''));
        $price = trim((string) $request->request->get('price', ''));
        $weight = trim((string) $request->request->get('weight', ''));
        $warehouse = $warehouseRepository->find($request->request->getInt('warehouse'));

        if ($name === '' || $description === '' || !is_numeric($price) || (float) $price <= 0 || !is_numeric($weight) || (float) $weight <= 0 || $warehouse === null) {
            return $this->render('product/new.html.twig', [
                'warehouses' => $warehouseRepository->findAll(),
                'error' => 'Заполните все поля и выберите склад.',
            ]);
        }

        $product = new Product();
        $product->setName($name)
            ->setDescription($description)
            ->setPrice($price)
            ->setWeight($weight)
            ->setWarehouse($warehouse);

        $entityManager->persist($product);
        $entityManager->flush();

        $this->addFlash('success', 'Товар добавлен.');

        return $this->redirectToRoute('product_index');
    }
}
