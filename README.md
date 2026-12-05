[README.md](https://github.com/user-attachments/files/35918996/README.md)
# Pixel Academy

Site de vente de formations en ligne (Symfony 8.1, Tailwind CSS, DaisyUI).

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@pixel.be` | `password` |
| Utilisateur | `lea@pixel.be` | `password` |

L'administration est accessible via `/admin`.

## Fonctionnalités ajoutées (hors énoncé)

- **Mailpit** : boîte mail de test en local pour le formulaire de contact (http://localhost:8025)
- **Panier** : ajout de formations au panier avec compteur dans la navbar, puis validation de l'inscription
- **Limitation des tentatives de connexion** (`login_throttling`) : blocage après plusieurs échecs
- **Pagination** des commentaires et des actualités (administration)
