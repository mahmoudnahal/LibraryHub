# LibraryHub

![Docker Build](https://github.com/mahmoudnahal/LibraryHub/actions/workflows/docker.yml/badge.svg)
LibraryHub is a library management web app built with Laravel and MySQL. Members browse the catalog and borrow books (up to 3 at a time, 14 days each). Admins manage books, categories and loans.

## Tech Stack

Laravel, PHP 8.3, MySQL 8, Tailwind CSS (Vite), Docker

## Build and Run with Docker

Requirement: Docker Desktop.

```bash
docker build -t libraryhub .
docker network create libraryhub-net
docker run -d --name libraryhub-db --network libraryhub-net --network-alias db -e MYSQL_DATABASE=libraryhub -e MYSQL_USER=libraryhub -e MYSQL_PASSWORD=secret -e MYSQL_ROOT_PASSWORD=rootsecret -v libraryhub-db-data:/var/lib/mysql mysql:8.0
docker run -d --name libraryhub-app --network libraryhub-net -p 8000:8000 libraryhub
```

The first start takes about a minute: the app waits for MySQL, runs the migrations and seeds demo data.

## Run with Docker Compose

```bash
docker compose up -d --build
```

This starts the app and MySQL together, and the app waits until the database is healthy. Stop it with `docker compose down`. Add `-v` to delete the database volume as well.

Use either the `docker run` commands above or Compose, not both at once, because both publish port 8000.

## Stop and Clean Up

```bash
docker stop libraryhub-app libraryhub-db
docker rm libraryhub-app libraryhub-db
docker network rm libraryhub-net
docker volume rm libraryhub-db-data
```

The last command deletes the database data.

## Configuration

- App port: 8000. To use another host port, change the left side of `-p`, for example `-p 9000:8000`.
- Database settings are in `.env.example` (host `db`) and must match the MySQL container variables above.
- The container creates its own `.env` and app key on first start, so no manual setup is needed.

## How to Test

Open http://localhost:8000 and log in with one of the demo accounts:

- Member: `member@libraryhub.test` / `password`
- Admin: `admin@libraryhub.test` / `password`

As the member, open Books, borrow a book, then return it from My Loans. As the admin, open Manage to add books and categories and to see all loans.

## Attribution

My own project, built on the Laravel framework (MIT license).

## Production URL

https://6b1426725e85e29f69279b39-e340d5.node-eu-d241.iximiuz.com

> Hosted on a temporary iximiuz Labs VPS (Ubuntu 26.04), so the link works only while the session is running.

## Deploy on a VPS (Ubuntu)

1. Check Git, and install it if missing:

```bash
git --version || (sudo apt update && sudo apt install -y git)
```

2. Install Docker and allow your user to run it:

```bash
curl -fsSL https://get.docker.com | sudo sh
sudo usermod -aG docker $USER
exec sudo su - $USER
```

3. Clone the repository:

```bash
git clone https://github.com/mahmoudnahal/LibraryHub.git
cd LibraryHub
```

4. Build and run the containers:

```bash
docker compose up -d --build
docker compose ps
```

5. Expose port `8000` (on iximiuz Labs: Expose HTTP(S) Ports, Public on, HTTPS off) and open the generated URL.

> The app forces HTTPS links for production, so styling will not load over plain `http://`.
