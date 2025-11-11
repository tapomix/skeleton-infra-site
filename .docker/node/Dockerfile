ARG NODE_VERSION=24

FROM node:${NODE_VERSION}-alpine

# Install git for npm packages from GitHub
RUN apk add --no-cache \
    bash \
    git

# Note: working_dir is set to /app/code in docker-compose
# Files are mounted at runtime, no chown needed at build time

USER node
