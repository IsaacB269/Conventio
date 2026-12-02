<?php

namespace App\Entity;

use App\Repository\LevelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LevelRepository::class)]
class Level
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Code du niveau (ex. « BTS-SIO-1 »).
     */
    #[ORM\Column(length: 50, unique: true)]
    private ?string $levelCode = null;

    /**
     * Nom lisible du niveau (ex. « Première année BTS SIO »).
     */
    #[ORM\Column(length: 100)]
    private ?string $levelName = null;

    /**
     * @var Collection<int, Student>
     */
    #[ORM\OneToMany(mappedBy: 'level', targetEntity: Student::class)]
    private Collection $students;

    /**
     * @var Collection<int, Professor>
     */
    #[ORM\ManyToMany(mappedBy: 'levels', targetEntity: Professor::class)]
    private Collection $professors;

    /**
     * @var Collection<int, InternshipDate>
     */
    #[ORM\OneToMany(mappedBy: 'level', targetEntity: InternshipDate::class)]
    private Collection $internshipDates;

    public function __construct()
    {
        $this->students = new ArrayCollection();
        $this->professors = new ArrayCollection();
        $this->internshipDates = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLevelCode(): ?string
    {
        return $this->levelCode;
    }

    public function setLevelCode(string $levelCode): static
    {
        $this->levelCode = $levelCode;

        return $this;
    }

    public function getLevelName(): ?string
    {
        return $this->levelName;
    }

    public function setLevelName(string $levelName): static
    {
        $this->levelName = $levelName;

        return $this;
    }

    /**
     * @return Collection<int, Student>
     */
    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function addStudent(Student $student): static
    {
        if (!$this->students->contains($student)) {
            $this->students->add($student);
            $student->setLevel($this);
        }

        return $this;
    }

    public function removeStudent(Student $student): static
    {
        if ($this->students->removeElement($student)) {
            if ($student->getLevel() === $this) {
                $student->setLevel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Professor>
     */
    public function getProfessors(): Collection
    {
        return $this->professors;
    }

    public function addProfessor(Professor $professor): static
    {
        if (!$this->professors->contains($professor)) {
            $this->professors->add($professor);
            $professor->addLevel($this);
        }

        return $this;
    }

    public function removeProfessor(Professor $professor): static
    {
        if ($this->professors->removeElement($professor)) {
            $professor->removeLevel($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, InternshipDate>
     */
    public function getInternshipDates(): Collection
    {
        return $this->internshipDates;
    }

    public function addInternshipDate(InternshipDate $internshipDate): static
    {
        if (!$this->internshipDates->contains($internshipDate)) {
            $this->internshipDates->add($internshipDate);
            $internshipDate->setLevel($this);
        }

        return $this;
    }

    public function removeInternshipDate(InternshipDate $internshipDate): static
    {
        if ($this->internshipDates->removeElement($internshipDate)) {
            if ($internshipDate->getLevel() === $this) {
                $internshipDate->setLevel(null);
            }
        }

        return $this;
    }
}
