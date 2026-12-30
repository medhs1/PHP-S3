<?php
require_once "stagiaire.php";

class formation{
    private string $intitule;
    private int $nbrJours;
    private array $stagiaires;

    public function __construct(string $intitule, int $nbrJours, array $stagiaires)
    {
        $this->intitule = $intitule;
        $this->nbrJours = $nbrJours;
        $this->stagiaires = $stagiaires;
    }

    public function getIntitule(): string 
    {
        return $this->intitule;
    }
    public function getNbrJours(): int 
    {
        return $this->nbrJours;
    }
    public function getStagiaires(): array 
    {
        return $this->stagiaires;
    }
    
    public function calculerMoyenneFormation(): float 
    {
        $sum = 0;
        if(count($this->stagiaires) == 0){
            return 0;
        }
        foreach($this->stagiaires as $stagiaire){
            $sum += $stagiaire->calculerMoyenne();
        }
        $moy = $sum / count($this->stagiaires);
        return number_format($moy, 2);
    }

    public function getIndexMax(): int
    {
        if(count($this->stagiaires) == 0)
        {
            return 0;
        }
        $max = $this->stagiaires[0]->calculerMoyenne();
        $indexMax = 0;
        for ($i = 1; $i < count($this->stagiaires); $i++) 
        {
            if ($max < $this->stagiaires[$i]->calculerMoyenne()) 
            {
                $max = $this->stagiaires[$i]->calculerMoyenne();
                $indexMax = $i;
            }
        }
        return $indexMax;
    }

    public function afficherNomMax(): string
    {
        $index = $this->getIndexMax();
        $nomIndice = $this->stagiaires[$index]->getNom();
        return $nomIndice;
    }

    public function afficherMinMax(): float
    {
        $index = $this->getIndexMax();
        $noteMin = $this->stagiaires[$index]->trouverMin();
        return number_format($noteMin, 2);
    }

    public function trouverMoyenneParNom($nomSearch)
    {
        foreach ($this->stagiaires as $stagiaire) {
            if ($stagiaire->getNom() == $nomSearch) 
            {
                return $stagiaire->calculerMoyenne();
            }
        }
        return null;
    }
}
?>