<?php

namespace App\Entity;

use App\Repository\ParametersRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Paramètres globaux de l'application (entité isolée, sans relation).
 * Une seule ligne attendue en base (page de paramétrage admin, US1/US2).
 */
#[ORM\Entity(repositoryClass: ParametersRepository::class)]
class Parameters
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $provisorName = null;

    #[ORM\Column(length: 180)]
    private ?string $provisorEmail = null;

    #[ORM\Column(length: 100)]
    private ?string $ddfptName = null;

    #[ORM\Column(length: 20)]
    private ?string $ddfptTel = null;

    #[ORM\Column(length: 180)]
    private ?string $ddfptEmail = null;

    /**
     * Format d'email étudiant (ex. « @lycee-faure.fr »), paramétrable par l'admin (US1).
     */
    #[ORM\Column(length: 100)]
    private ?string $emailFormatStudent = null;

    /**
     * Format d'email professeur (ex. « @ac-grenoble.fr »), paramétrable par l'admin (US1).
     */
    #[ORM\Column(length: 100)]
    private ?string $emailFormatProf = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProvisorName(): ?string
    {
        return $this->provisorName;
    }

    public function setProvisorName(string $provisorName): static
    {
        $this->provisorName = $provisorName;

        return $this;
    }

    public function getProvisorEmail(): ?string
    {
        return $this->provisorEmail;
    }

    public function setProvisorEmail(string $provisorEmail): static
    {
        $this->provisorEmail = $provisorEmail;

        return $this;
    }

    public function getDdfptName(): ?string
    {
        return $this->ddfptName;
    }

    public function setDdfptName(string $ddfptName): static
    {
        $this->ddfptName = $ddfptName;

        return $this;
    }

    public function getDdfptTel(): ?string
    {
        return $this->ddfptTel;
    }

    public function setDdfptTel(string $ddfptTel): static
    {
        $this->ddfptTel = $ddfptTel;

        return $this;
    }

    public function getDdfptEmail(): ?string
    {
        return $this->ddfptEmail;
    }

    public function setDdfptEmail(string $ddfptEmail): static
    {
        $this->ddfptEmail = $ddfptEmail;

        return $this;
    }

    public function getEmailFormatStudent(): ?string
    {
        return $this->emailFormatStudent;
    }

    public function setEmailFormatStudent(string $emailFormatStudent): static
    {
        $this->emailFormatStudent = $emailFormatStudent;

        return $this;
    }

    public function getEmailFormatProf(): ?string
    {
        return $this->emailFormatProf;
    }

    public function setEmailFormatProf(string $emailFormatProf): static
    {
        $this->emailFormatProf = $emailFormatProf;

        return $this;
    }
}
