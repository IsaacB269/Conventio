<?php

namespace App\Entity;

use App\Repository\ProfessorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Professeur : hérite de User (héritage JOINED, table professor).
 * Aucun attribut propre au modèle ; il est relié à plusieurs niveaux (choix multiple, US5).
 */
#[ORM\Entity(repositoryClass: ProfessorRepository::class)]
#[ORM\Table(name: 'professor')]
class Professor extends User
{
    // id hérité de User (JOINED : la table professor partage la clé primaire de user)

    /**
     * @var Collection<int, Level>
     */
    #[ORM\ManyToMany(targetEntity: Level::class, inversedBy: 'professors')]
    private Collection $levels;

    public function __construct()
    {
        $this->levels = new ArrayCollection();
    }

    /**
     * @return Collection<int, Level>
     */
    public function getLevels(): Collection
    {
        return $this->levels;
    }

    public function addLevel(Level $level): static
    {
        if (!$this->levels->contains($level)) {
            $this->levels->add($level);
        }

        return $this;
    }

    public function removeLevel(Level $level): static
    {
        $this->levels->removeElement($level);

        return $this;
    }
}
