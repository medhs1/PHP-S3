<?php 
class Stagiaire{
    private string $nom;
    private array $notes;
    

    public function __construct(string $nom, array $notes)
    {
        $this->nom = $nom;
        $this->notes = $notes;
    }

    public function getNom(): string 
    {
        return $this->nom;
    }
    public function getNotes(): array 
    {
        return $this->notes;
    }

    public function calculerMoyenne(): float
    {
        $sum = 0;
        if(count($this->notes) == 0){
            return 0;
        }
        foreach($this->notes as $note){
            $sum += $note;
        }
        $moy = $sum / count($this->notes);
        return number_format($moy, 2);
    }

    public function trouverMax(): float 
    {
        $max = $this->notes[0];
        for($i = 0; $i < count($this->notes); $i++){
            if($max < $this->notes[$i]){
                $max = $this->notes[$i];
            }
        }
        return $max;
    }

    public function trouverMin(): float 
    {
        $min = $this->notes[0];
        for($i = 0; $i < count($this->notes); $i++){
            if($min > $this->notes[$i]){
                $min = $this->notes[$i];
            }
        }
        return $min;
    }
}

?>