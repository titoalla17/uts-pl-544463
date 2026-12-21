# Versi dikunci dua lapis: tag (mudah dibaca) + digest (tidak bisa ditimpa).
FROM node:22.24.0-alpine3.24@sha256:c61d3350ca158f233d0089b94230c2225bbad04cf25d7c7b9f7dd1a113ff8a75 AS build
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
ARG VITE_API_BASE_URL=/api
ENV VITE_API_BASE_URL=${VITE_API_BASE_URL}
RUN npm run build

# Image akhir hanya berisi Nginx + hasil build; Node dan node_modules tidak ikut.
FROM nginx:1.30.9-alpine-slim@sha256:2192246648c6f5e77d39051cc572201eca0eb006a4bad0347eeab4768415b682 AS runtime
# Tambalan CVE busybox yang terbit setelah image dasar dibuat (temuan Trivy).
RUN apk upgrade --no-cache busybox busybox-binsh ssl_client
# Agar Nginx bisa berjalan tanpa root: PID dipindah ke /tmp dan folder cache
# menjadi milik user nginx. grep membuat build gagal bila sed tidak mengenai sasaran.
RUN sed -i -E -e 's|^pid[[:space:]].*|pid /tmp/nginx.pid;|' -e '/^user[[:space:]]/d' /etc/nginx/nginx.conf \
    && grep -q '^pid /tmp/nginx.pid;' /etc/nginx/nginx.conf \
    && chown -R nginx:nginx /var/cache/nginx
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY docker/security-headers.conf /etc/nginx/snippets/security-headers.conf
# Aset statis sengaja tetap milik root: Nginx cukup membaca, tidak perlu menulis.
COPY --from=build /app/dist /usr/share/nginx/html

USER nginx
EXPOSE 8080
HEALTHCHECK --interval=15s --timeout=5s --start-period=5s --retries=3 \
    CMD wget -q -O /dev/null http://127.0.0.1:8080/ || exit 1
