FROM roundcube/roundcubemail:1.6.10-apache

# Install Docker CLI via direct binary download — avoids apt repo setup entirely.
# Only the docker binary is extracted (not the full daemon).
RUN curl -fsSL https://download.docker.com/linux/static/stable/x86_64/docker-27.3.1.tgz \
    | tar -xz --strip-components=1 -C /usr/local/bin docker/docker