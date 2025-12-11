# Imagem base CentOS
FROM centos:7

# Metadados
LABEL maintainer="kobori"
LABEL description="CentOS 7 com Apache e PHP"

# CORREÇÃO: Atualizar para usar CentOS Vault (repositórios arquivados)
RUN sed -i 's/mirrorlist/#mirrorlist/g' /etc/yum.repos.d/CentOS-* && \
    sed -i 's|#baseurl=http://mirror.centos.org|baseurl=http://vault.centos.org|g' /etc/yum.repos.d/CentOS-*

# Atualizar sistema e instalar repositórios necessários
RUN yum -y update && \
    yum -y install epel-release && \
    yum -y install http://rpms.remirepo.net/enterprise/remi-release-7.rpm

# Instalar Apache
RUN yum -y install httpd

# Instalar PHP 8.0 e extensões necessárias
RUN yum -y install yum-utils && \
    yum-config-manager --enable remi-php80 && \
    yum -y install \
    php \
    php-cli \
    php-common \
    php-mysqlnd \
    php-pdo \
    php-gd \
    php-mbstring \
    php-xml \
    php-json \
    php-curl \
    php-zip \
    php-intl \
    php-opcache

# Configurar Apache
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/httpd/conf/httpd.conf

# Criar diretório para aplicação
RUN mkdir -p /var/www/html

# Expor porta 80
EXPOSE 80

# Criar script de inicialização
RUN echo '#!/bin/bash' > /start.sh && \
    echo 'httpd -D FOREGROUND' >> /start.sh && \
    chmod +x /start.sh

# Comando para iniciar Apache
CMD ["/start.sh"]