# 🍕 Mamma Byte — La Pizzeria (CTF Web)

CTF web « boîte noire » sur le thème d'une pizzeria napolitaine fictive, **Mamma Byte**.
Le joueur part du site public et progresse jusqu'au compromission complète de la machine (root), en passant par plusieurs vulnérabilités web et système classiques.

> ⚠️ **Environnement volontairement vulnérable.** À déployer uniquement sur une VM isolée / un réseau de lab. Ne jamais exposer sur Internet. Toutes les données sont fictives.

---

## 🎯 Vulnérabilités couvertes

| Catégorie | Techniques |
|---|---|
| **Reconnaissance** | `robots.txt`, énumération de répertoires |
| **LFI** | Inclusion de fichier locale (`menu.php?page=`), lecture hors webroot |
| **Injection SQL** | Bypass d'authentification + UNION (page de connexion) |
| **Cracking** | Hash de mot de passe (SHA-256 / rockyou) |
| **Encodage** | Base62 / Base45 / ROT13 / César |
| **Élévation de privilèges** | Binaire SUID (GTFOBins) |
| **Forensique / Stéganographie** | En-tête PNG corrompu à réparer |

(Le détail complet des flags et du chemin de compromission se trouve dans le **writeup** — voir plus bas.)

---

## 🧱 Pile technique

- **PHP** (site web)
- **SQLite** (base `data/mamma.db`)
- **Apache 2** + `mod_php` sur **Ubuntu**

## 🚀 Déploiement

```bash
# prérequis
sudo apt update
sudo apt install -y apache2 php libapache2-mod-php php-sqlite3

# déployer le site
sudo cp -r src/* /var/www/html/
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R a+rX /var/www/html

# la base doit être inscriptible par le serveur web
sudo chown -R www-data:www-data /var/www/html/data
sudo chmod 775 /var/www/html/data
sudo chmod 664 /var/www/html/data/mamma.db

# activer les .htaccess (protection du dossier data/)
sudo sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf  # dans <Directory /var/www/>
sudo systemctl restart apache2
```

Accès : `http://<IP-de-la-VM>/`

### Mise en place des parties « système » (flags 3 et privesc)
Ces étapes se configurent côté OS (hors fichiers web) — voir le writeup pour le détail :
- création des comptes Linux (ex. `carlos`, `luigi`),
- binaire **SUID** laissé exploitable (GTFOBins),
- flag final sous forme d'**image PNG à l'en-tête corrompu** dans `/root`.

---

## 📂 Structure du dépôt

```
.
├── README.md          # ce fichier
├── WRITEUP.pdf         # correction complète pas à pas (⚠️ SPOILERS)
├── src/               # le code du site (à copier dans /var/www/html)
│   ├── index.php
│   ├── menu.php
│   ├── connexion.php
│   ├── cuisine.php
│   ├── pizzas/
│   ├── coffre/
│   ├── data/          # base SQLite + schéma
│   └── assets/
└── .gitignore
```

---

## 📖 Writeup

La solution complète (chemin de compromission, payloads, remédiations) est dans **[WRITEUP.pdf](./WRITEUP.pdf)**.

> 🚨 **SPOILERS** : ne lis le writeup qu'après avoir tenté le challenge, ou si tu déploies le CTF pour d'autres joueurs.
> Pour partager le challenge **sans** la solution, publie le writeup sur une **branche séparée** (voir plus bas).

---

## 👥 Auteurs

- NISSAOU Nissao Blaise — Secrétaire
- AKPO Crecel Thalès — Manager technique
- Boubou Samassa — Attaquant

Encadrant : Ewen Gislais

---

## ⚖️ Avertissement

Ce projet contient du code **intentionnellement vulnérable** à des fins pédagogiques.
Son déploiement se fait sous votre responsabilité, en environnement **isolé** uniquement.
