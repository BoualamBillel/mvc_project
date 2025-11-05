<?php
class ProductModel
{
    private PDO $bdd;
    private PDOStatement $getProducts;
    private PDOStatement $getProduct;
    private PDOStatement $addProduct;
    private PDOStatement $deleteProduct;
    private PDOStatement $editProduct;
    function __construct()
    {
        // Connexion à la BDD
        $this->bdd = new PDO("mysql:host=bdd;dbname=app-database", "root", "root");

        // Creation de la requete préparée
        $this->getProducts = $this->bdd->prepare("SELECT * FROM `Produit` LIMIT :limit");

        $this->getProduct = $this->bdd->prepare("SELECT * FROM `Produit` WHERE id = :id");

        $this->addProduct = $this->bdd->prepare("INSERT INTO `Produit` (name, price, image) VALUES (:name, :price, :image)");
        
        $this->deleteProduct = $this->bdd->prepare("DELETE * FROM `Produit` WHERE id = :id");

        $this->editProduct = $this->bdd->prepare("UPDATE `Produit` SET name = :name, price = :price, image = :image WHERE id = :id");
    }
    public function getAll(int $limit = 50): array
    {
        $this->getProducts->bindValue(":limit", $limit, PDO::PARAM_INT);
        $this->getProducts->execute();

        // Récupération de la réponse
        $rawProducts = $this->getProducts->fetchAll(PDO::FETCH_ASSOC);

        // Formater la réponse dans un Tableau
        $productEntity = [];
        foreach ($rawProducts as $rawProduct) {
            $productEntity[] = new ProductEntity(
                $rawProduct["name"],
                $rawProduct["price"],
                $rawProduct["image"],
                $rawProduct["id"]
            );
        }

        // Renvoyer le Tableau
        return $productEntity;
    }

    public function get($id): ProductEntity|null
    {
        try {
            $this->getProduct->bindValue(":id", $id, PDO::PARAM_INT);
            $this->getProduct->execute();

            // Récupération de la réponse
            $rawProduct = $this->getProduct->fetch(PDO::FETCH_ASSOC);

            if (!$rawProduct) {
                console("Aucun produit trouvé avec cet ID");
                return null;
            }

            $productEntity = new ProductEntity(
                $rawProduct["name"],
                $rawProduct["price"],
                $rawProduct["image"],
                $rawProduct["id"]

            );

            // Retourne le produit
            return $productEntity;

        } catch (PDOException $e) {
            console("Erreur SQL lors de la récupération d'un produit par son ID : " . $e->getMessage());
            return null;
        }
    }

    public function add(string $name, float $price, string $image): void
    {
        try {
            $this->addProduct->bindValue(":name", $name, PDO::PARAM_STR);
            $this->addProduct->bindValue(":price", $price, PDO::PARAM_INT);
            $this->addProduct->bindValue(":image", $image, PDO::PARAM_STR);

            $this->addProduct->execute();

        } catch (PDOException $e) {
            console("Erreur SQL lors de l'ajout d'un produit dans la table Produit : " . $e->getMessage());
            return;
        }
    }

    public function del(int $id): void
    {
        try {
            $this->deleteProduct->bindValue(":id", $id);
            $this->deleteProduct->execute();

        } catch (PDOException $e) {
            console("Erreur SQL lors de la suppression d'un produit : " . $e->getMessage());
            return;
        }
    }

    public function edit(int $id, ?string $name = null, ?float $price = null, ?string $image = null)
    {
            try {
                $this->editProduct->bindValue("name", $name);
                $this->editProduct->bindValue("price", $price);
                $this->editProduct->bindValue("image", $image);
                $this->editProduct->bindValue("id", $id);

                $this->editProduct->execute();
            } catch (PDOException $e) {
                console("Erreur SQL lors de la modification d'un Produit : " . $e->getMessage());
                return;
            }
    }
}

class ProductEntity
{
    private $name;
    private $price;
    private $image;
    private int|null $id;

    // Getter
    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function getId(): int
    {
        return $this->id;
    }

    //Constante de classe
    private const NAME_MIN_LENGHT = 3;
    private const PRICE_MIN = 0;
    private const DEFAULT_IMG_URL = "/public/images/default.png";

    // Setter
    function setName(string $name)
    {
        if (strlen($name) < $this::NAME_MIN_LENGHT) {
            throw new Error('Name is too short, minimum length is ' . $this::NAME_MIN_LENGHT);
        }else {
            $this->name = $name;
        }
    }
    function setPrice(float $price)
    {
        if ($price < $this::PRICE_MIN) {
            throw new Error('Minimum price allowed is ' . $this::PRICE_MIN);
        }
        $this->price = $price;
    }

    function setImage(string $image)
    {
        if (strlen($image) <= 0) {
            $this->image = $this::DEFAULT_IMG_URL;
        }else {
            $this->image = $image;
        }
    }

    function __construct(string $name, float $price, string $image, ?int $id = null)
    {
        $this->setName($name);
        $this->setPrice($price);
        $this->setImage($image);
        $this->id = $id;
    }
}