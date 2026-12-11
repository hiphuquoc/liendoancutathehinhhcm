# Scripts — liendoancutathehinhhcm-web

## Dev (máy local / Docker volume-mount)

Tránh `docker compose build` mỗi lần đổi CSS/JS — volume đã mount code (Vite):

```bash
bash scripts/dev-refresh.sh            # npm run build + artisan clear
bash scripts/dev-refresh.sh --ci       # npm ci + npm run build + artisan clear
bash scripts/dev-refresh.sh --fast     # chỉ npm run build (bỏ qua npm ci)
bash scripts/dev-refresh.sh --skip-npm # chỉ clear Laravel cache
bash scripts/dev-refresh.sh --restart  # + docker restart liendoancutathehinhhcm-web
```

## Production (VPS)

Mặc định **không** npm build trên VPS — chạy `dev-refresh.sh` local trước khi push.

```bash
bash scripts/deploy-docker.sh              # git pull master → composer → migrate → cache → restart
bash scripts/deploy-docker.sh --skip-pull
bash scripts/deploy-docker.sh --with-assets  # chỉ khi cần build Vite trên VPS
```

## Docker disk hygiene

Script deploy **không** `docker compose build` (dùng image PHP dev/prod sẵn).
Nếu máy/VPS từng build image (`--no-cache`): **bắt buộc** `docker image prune -f && docker builder prune -af` — xem `/home/dev/projects/server/DOCKER-DISK-HYGIENE.md`.
