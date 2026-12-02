<?php

namespace App\Entity;

use App\Repository\OrganisationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrganisationRepository::class)]
class Organisation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $addressHq = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $postalCodeHq = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $cityHq = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $countryHq = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $website = null;

    #[ORM\Column(length: 14, unique: true, nullable: true)]
    private ?string $siret = null;

    /**
     * Responsable (signataire côté entreprise).
     */
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $respName = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $respFunction = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $respEmail = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $respPhone = null;

    /**
     * Assurance responsabilité civile de l'entreprise.
     */
    #[ORM\Column(length: 150, nullable: true)]
    private ?string $insuranceName = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $insuranceContract = null;

    /**
     * @var Collection<int, Tutor>
     */
    #[ORM\OneToMany(mappedBy: 'organisation', targetEntity: Tutor::class)]
    private Collection $tutors;

    /**
     * @var Collection<int, Contract>
     */
    #[ORM\OneToMany(mappedBy: 'organisation', targetEntity: Contract::class)]
    private Collection $contracts;

    public function __construct()
    {
        $this->tutors = new ArrayCollection();
        $this->contracts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getAddressHq(): ?string
    {
        return $this->addressHq;
    }

    public function setAddressHq(?string $addressHq): static
    {
        $this->addressHq = $addressHq;

        return $this;
    }

    public function getPostalCodeHq(): ?string
    {
        return $this->postalCodeHq;
    }

    public function setPostalCodeHq(?string $postalCodeHq): static
    {
        $this->postalCodeHq = $postalCodeHq;

        return $this;
    }

    public function getCityHq(): ?string
    {
        return $this->cityHq;
    }

    public function setCityHq(?string $cityHq): static
    {
        $this->cityHq = $cityHq;

        return $this;
    }

    public function getCountryHq(): ?string
    {
        return $this->countryHq;
    }

    public function setCountryHq(?string $countryHq): static
    {
        $this->countryHq = $countryHq;

        return $this;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): static
    {
        $this->website = $website;

        return $this;
    }

    public function getSiret(): ?string
    {
        return $this->siret;
    }

    public function setSiret(?string $siret): static
    {
        $this->siret = $siret;

        return $this;
    }

    public function getRespName(): ?string
    {
        return $this->respName;
    }

    public function setRespName(?string $respName): static
    {
        $this->respName = $respName;

        return $this;
    }

    public function getRespFunction(): ?string
    {
        return $this->respFunction;
    }

    public function setRespFunction(?string $respFunction): static
    {
        $this->respFunction = $respFunction;

        return $this;
    }

    public function getRespEmail(): ?string
    {
        return $this->respEmail;
    }

    public function setRespEmail(?string $respEmail): static
    {
        $this->respEmail = $respEmail;

        return $this;
    }

    public function getRespPhone(): ?string
    {
        return $this->respPhone;
    }

    public function setRespPhone(?string $respPhone): static
    {
        $this->respPhone = $respPhone;

        return $this;
    }

    public function getInsuranceName(): ?string
    {
        return $this->insuranceName;
    }

    public function setInsuranceName(?string $insuranceName): static
    {
        $this->insuranceName = $insuranceName;

        return $this;
    }

    public function getInsuranceContract(): ?string
    {
        return $this->insuranceContract;
    }

    public function setInsuranceContract(?string $insuranceContract): static
    {
        $this->insuranceContract = $insuranceContract;

        return $this;
    }

    /**
     * @return Collection<int, Tutor>
     */
    public function getTutors(): Collection
    {
        return $this->tutors;
    }

    public function addTutor(Tutor $tutor): static
    {
        if (!$this->tutors->contains($tutor)) {
            $this->tutors->add($tutor);
            $tutor->setOrganisation($this);
        }

        return $this;
    }

    public function removeTutor(Tutor $tutor): static
    {
        if ($this->tutors->removeElement($tutor)) {
            if ($tutor->getOrganisation() === $this) {
                $tutor->setOrganisation(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Contract>
     */
    public function getContracts(): Collection
    {
        return $this->contracts;
    }

    public function addContract(Contract $contract): static
    {
        if (!$this->contracts->contains($contract)) {
            $this->contracts->add($contract);
            $contract->setOrganisation($this);
        }

        return $this;
    }

    public function removeContract(Contract $contract): static
    {
        if ($this->contracts->removeElement($contract)) {
            if ($contract->getOrganisation() === $this) {
                $contract->setOrganisation(null);
            }
        }

        return $this;
    }
}
