# -------- Stage 1 : build --------
FROM node:20-bullseye AS builder

WORKDIR /app

# Copier seulement les fichiers package pour optimiser le cache
COPY app/package*.json ./

# Installer les dépendances
RUN npm ci --legacy-peer-deps

# Copier tout le code frontend
COPY app/ ./

# Build du frontend (React / Vue / autre)
RUN npm run build

# -------- Stage 2 : serveur Nginx --------
FROM nginx:alpine

# Copier build final
COPY --from=builder /app/dist /usr/share/nginx/html

# Sécurité nginx : désactiver autoindex, ajouter headers basiques
RUN echo "server_tokens off;" >> /etc/nginx/conf.d/default.conf \
 && echo "autoindex off;" >> /etc/nginx/conf.d/default.conf \
 && echo "add_header X-Content-Type-Options nosniff;" >> /etc/nginx/conf.d/default.conf \
 && echo "add_header X-Frame-Options SAMEORIGIN;" >> /etc/nginx/conf.d/default.conf

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
