# Technical Notes

## Biggest Docker problem

The first `docker build` failed after about ten minutes. The `npm ci` step in the assets stage stopped with `ETIMEDOUT` while downloading packages from the npm registry, and the Composer step showed `CANCELED` because both stages build at the same time and the first failure stops the other. The Dockerfile itself was fine. I checked the connection from inside Docker with `docker run --rm node:22-alpine npm ping`, which answered after almost a second, so the problem was a slow network. I ran the same build again and it finished.

## Most important Git/GitHub lesson

Check what goes into the repository before the first push. I ran `git ls-files` to confirm that `.env`, `vendor` and `node_modules` were not tracked, because secrets and downloaded dependencies should never be pushed to GitHub.

## Assignment 3: VPS Deployment

**Provider:** iximiuz Labs, Ubuntu 26.04 playground (temporary VPS, 4 CPU, 10 GiB RAM, 80 GiB disk)

### Challenges and Solutions

1. **Docker was not installed.** Git was available, but `docker` returned "command not found". I installed it with the official script: `curl -fsSL https://get.docker.com | sudo sh`.
2. **Running Docker without sudo.** I added my user to the `docker` group, but `newgrp` was not available, so I reloaded the session with `exec sudo su - $USER`.
3. **Exposing the app.** I exposed port 8000 as public, with the backend HTTPS option off because the container serves plain HTTP.
4. **Page loaded without styling.** The public URL uses HTTPS, but Laravel generated `http://` asset links. I fixed it with `URL::forceScheme("https")` in `AppServiceProvider` and rebuilt with `docker compose up -d --build`.
5. **Temporary server.** The session has a time limit, so the production URL works only while it is running.
