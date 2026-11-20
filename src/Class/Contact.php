<?php

namespace App\Class;
use App\Entity\User;
use Symfony\Component\Validator\Constraints as Assert;
class Contact
{
 #[Assert\NotNull(message: 'Choisis un destinataire.')]
    private ?User $recipient = null;

    #[Assert\NotBlank(message: 'Entre ton prénom.')]
    private ?string $firstName = null;

    #[Assert\NotBlank(message: 'Entre ton nom.')]
    private ?string $lastName = null;

    #[Assert\NotBlank(message: 'Entre ton email.')]
    #[Assert\Email(message: 'Cette adresse email n\'est pas valide.')]
    private ?string $email = null;

    #[Assert\NotBlank(message: 'Entre un sujet.')]
    #[Assert\Length(max: 150, maxMessage: 'Le sujet est trop long.')]
    private ?string $subject = null;

    #[Assert\NotBlank(message: 'Écris ton message.')]
    #[Assert\Length(min: 10, minMessage: 'Ton message doit faire au moins {{ limit }} caractères.')]
    private ?string $message = null;

  public function getRecipient(): ?User
  {
    return $this->recipient;
  }

  public function setRecipient(?User $recipient): static
  {
    $this->recipient = $recipient;
    return $this;
  }

  public function getFirstName(): ?string
  {
    return $this->firstName;
  }

  public function setFirstName(string $firstName): static
  {
    $this->firstName = $firstName;

    return $this;
  }

  public function getLastName(): ?string
  {
    return $this->lastName;
  }

  public function setLastName(string $lastName): static
  {
    $this->lastName = $lastName;

    return $this;
  }

  public function getEmail(): ?string
  {
    return $this->email;
  }

  public function setEmail(string $email): static
  {
    $this->email = $email;

    return $this;
  }

  public function getMessage(): ?string
  {
    return $this->message;
  }

  public function setMessage(string $message): static
  {
    $this->message = $message;

    return $this;
  }

  public function getSubject(): ?string
  {
    return $this->subject;
  }

  public function setSubject(string $subject): static
  {
    $this->subject = $subject;

    return $this;
  }
}
