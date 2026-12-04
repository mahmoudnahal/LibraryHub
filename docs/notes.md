# Technical Notes

## Biggest Docker problem

The first `docker build` failed after about ten minutes. The `npm ci` step in the assets stage stopped with `ETIMEDOUT` while downloading packages from the npm registry, and the Composer step showed `CANCELED` because both stages build at the same time and the first failure stops the other. The Dockerfile itself was fine. I checked the connection from inside Docker with `docker run --rm node:22-alpine npm ping`, which answered after almost a second, so the problem was a slow network. I ran the same build again and it finished.

## Most important Git/GitHub lesson

Check what goes into the repository before the first push. I ran `git ls-files` to confirm that `.env`, `vendor` and `node_modules` were not tracked, because secrets and downloaded dependencies should never be pushed to GitHub.
