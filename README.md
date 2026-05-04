# K-MAX WordPress Theme

K-MAX is a dark WordPress technology blog theme with two switchable visual styles:

- Geek Green
- Neon Purple

The active style is controlled from WordPress Customizer:

`Appearance -> Customize -> 主题风格 -> 设计风格`

## Structure

- `themes/kmax/` - WordPress theme source
- `docs/` - development notes and site content audit records
- `docs/design/` - visual references and source design assets
- `dist/` - generated theme packages, ignored by Git
- `docker-compose.yml` - local WordPress development environment
- `seed-kmax-dev.sh` - local demo data seed script

## Local Development

Start WordPress:

```bash
docker compose up -d
```

Open:

- Site: `http://127.0.0.1:8088/`
- Admin: `http://127.0.0.1:8088/wp-admin/`

Default local credentials are documented in `docs/kmax-theme-dev.md`.

## Build Package

Generate an uploadable theme zip:

```bash
cd themes
python3 -m zipfile -c ../dist/kmax-theme.zip kmax
```

The zip root is `kmax/`, so it can be uploaded directly in WordPress admin.

## Branching

- `main` is the protected production branch.
- `develop` is the integration branch for active development.
- Changes should be pushed to `develop` and merged to `main` by pull request only.
