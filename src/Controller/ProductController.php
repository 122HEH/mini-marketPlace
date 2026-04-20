<?php
namespace App\Controller;
use App\Entity\Product;                 
use App\Form\ProductType;                
use App\Repository\ProductRepository;    
use App\Service\CommissionCalculator;    // Service de calcul de commission
use Doctrine\ORM\EntityManagerInterface; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; 
use Symfony\Component\HttpFoundation\Request;  
use Symfony\Component\HttpFoundation\Response; 
use Symfony\Component\Routing\Attribute\Route; 
//Contrôleur qui gère toutes les actions liées aux produits :Afficher la liste des produits disponibles; Marquer un produit comme vendu;Ajouter un nouveau produit
 
class ProductController extends AbstractController
{
//Symfony crée et injecte automatiquement CommissionCalculator
    public function __construct(
        private readonly CommissionCalculator $commissionCalculator,
    ) {}
    // ROUTE 1 : Afficher la liste des produits disponibles
    
    #[Route('/products', name: 'product_index', methods: ['GET'])]
    // affichage de la liste des produits disponibles
    public function index(ProductRepository $productRepository): Response
    // ProductRepository est injecté automatiquement par Symfony
    {// Récupère UNIQUEMENT les produits avec status = "available"
        // Les produits "sold" ne sont PAS affichés dans la liste
        $products = $productRepository->findAvailable();
    // Tableau qui va stocker les produits + leurs commissions calculées
        $productsData = [];
     // Pour chaque produit disponible on calcule sa commission
        foreach ($products as $product) {
     // Calcule la commission via le service CommissionCalculator
            $commission = $this->commissionCalculator->calculate($product);
     // On ajoute un tableau associatif pour chaque produit
            $productsData[] = [
                'product'    => $product,            
                'commission' => round($commission, 2), 
            ];
        }

        // On envoie les données au template Twig pour affichage
        return $this->render('product/index.html.twig', [
            'productsData' => $productsData,
        ]);
    }

    // ROUTE 2 : Marquer un produit comme vendu
    
    #[Route('/product/{id}/sell', name: 'product_sell', methods: ['POST'])]
    // methods: ['POST'] → seulement via bouton, pas en tapant l'URL
    // {id} est dynamique → l'id du produit à vendre
    public function sell(
        int $id,                               
        ProductRepository $productRepository,   
        EntityManagerInterface $entityManager   // pour sauvegarder la modification
    ): Response {

        // Cherche le produit par son id en base de données
        $product = $productRepository->find($id);

        // Si le produit n'existe pas → page 404 automatique
        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé.');
        }

        // Si le produit est déjà vendu → message erreur + retour liste
        if ($product->getStatus() === 'sold') {
            $this->addFlash('error', 'Ce produit est déjà vendu');
            return $this->redirectToRoute('product_index');
        }

        // Change le status de "available" à "sold"
        $product->setStatus('sold');

        try {
            // flush() = sauvegarde la modification en base de données
            $entityManager->flush();
            // Message vert de succès affiché dans le template
            $this->addFlash('success', 'Produit marqué comme vendu avec succès !');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Impossible de marquer ce produit comme vendu.');
        }

        // Dans tous les cas → retour à la liste des produits
        return $this->redirectToRoute('product_index');
    }

    // ROUTE 3 : Ajouter un nouveau produit
    // URL : GET /product/new  → afficher le formulaire
   
    #[Route('/product/new', name: 'product_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,                     // contient les données POST du formulaire
        EntityManagerInterface $entityManager  // pour sauvegarder le nouveau produit
    ): Response {

        // Crée un objet Product vide
        $product = new Product();

        // Fixe le status à "available" par défaut
        // Ce champ N'EST PAS dans le formulaire → on le fixe manuellement
        $product->setStatus('available');

        // Crée le formulaire lié à notre objet $product
        $form = $this->createForm(ProductType::class, $product);

        // Si requête POST → remplit $product avec les données du formulaire
        // Si requête GET  → ne fait rien (affiche juste le formulaire vide)
        $form->handleRequest($request);

        // Vérifie que le formulaire est soumis ET valide
        if ($form->isSubmitted() && $form->isValid()) {

            try {
                // persist() = dit à Doctrine de surveiller ce NOUVEL objet
                // Nécessaire uniquement pour les nouveaux objets
                $entityManager->persist($product);

                // flush() = sauvegarde réellement en base de données
                $entityManager->flush();

                // Message vert de succès
                $this->addFlash('success', 'Produit ajouté avec succès !');

                // Redirection vers la liste après ajout réussi
                return $this->redirectToRoute('product_index');

            } catch (\Throwable $e) {
                // Si erreur base de données → message rouge d'erreur
                $this->addFlash('error', 'Erreur lors de l\'enregistrement du produit.');
            }
        }

        // Affiche le formulaire :
        // - Si GET → formulaire vide
        // - Si POST invalide → formulaire avec erreurs
        return $this->render('product/new.html.twig', [
            'form' => $form, // on passe le formulaire au template
        ]);
    }
}