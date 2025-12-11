#!/bin/bash

# Script para publicar imagem no Docker Hub
# Autor: Kobori
# Uso: ./publish.sh [versão]

# Cores
BLUE='\033[0;34m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Configurações
DOCKER_USERNAME="kobori"
IMAGE_NAME="centos-apache-php"
DEFAULT_VERSION="1.0.0"

# Usar versão passada como argumento ou versão padrão
VERSION="${1:-$DEFAULT_VERSION}"

echo -e "${BLUE}"
echo "╔════════════════════════════════════════════════════════════╗"
echo "║          Publicar Imagem no Docker Hub                    ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo -e "${NC}"

# Verificar se Docker está instalado
if ! command -v docker &> /dev/null; then
    echo -e "${RED}❌ Docker não está instalado!${NC}"
    exit 1
fi

echo -e "${GREEN}✓ Docker instalado${NC}"
echo -e "${BLUE}📦 Imagem: ${DOCKER_USERNAME}/${IMAGE_NAME}${NC}"
echo -e "${BLUE}🏷️  Versão: ${VERSION}${NC}"
echo ""

# Confirmar ação
read -p "Deseja continuar com a publicação? (s/N): " -n 1 -r
echo ""
if [[ ! $REPLY =~ ^[Ss]$ ]]; then
    echo -e "${YELLOW}❌ Publicação cancelada${NC}"
    exit 0
fi

# 1. Login no Docker Hub
echo ""
echo -e "${BLUE}1️⃣ Fazendo login no Docker Hub...${NC}"
if ! docker login; then
    echo -e "${RED}❌ Erro ao fazer login no Docker Hub${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Login realizado com sucesso${NC}"

# 2. Build da imagem
echo ""
echo -e "${BLUE}2️⃣ Construindo imagem...${NC}"
echo -e "${YELLOW}⏳ Isso pode levar alguns minutos...${NC}"

if ! docker build -t ${DOCKER_USERNAME}/${IMAGE_NAME}:latest .; then
    echo -e "${RED}❌ Erro ao construir imagem${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Imagem construída com sucesso${NC}"

# 3. Criar tags
echo ""
echo -e "${BLUE}3️⃣ Criando tags...${NC}"

# Tag com versão completa (ex: 1.0.0)
docker tag ${DOCKER_USERNAME}/${IMAGE_NAME}:latest ${DOCKER_USERNAME}/${IMAGE_NAME}:${VERSION}
echo -e "${GREEN}✓ Tag criada: ${VERSION}${NC}"

# Tag com versão minor (ex: 1.0)
VERSION_MINOR=$(echo $VERSION | cut -d. -f1-2)
docker tag ${DOCKER_USERNAME}/${IMAGE_NAME}:latest ${DOCKER_USERNAME}/${IMAGE_NAME}:${VERSION_MINOR}
echo -e "${GREEN}✓ Tag criada: ${VERSION_MINOR}${NC}"

# Tag com versão major (ex: 1)
VERSION_MAJOR=$(echo $VERSION | cut -d. -f1)
docker tag ${DOCKER_USERNAME}/${IMAGE_NAME}:latest ${DOCKER_USERNAME}/${IMAGE_NAME}:${VERSION_MAJOR}
echo -e "${GREEN}✓ Tag criada: ${VERSION_MAJOR}${NC}"

# Tags adicionais
docker tag ${DOCKER_USERNAME}/${IMAGE_NAME}:latest ${DOCKER_USERNAME}/${IMAGE_NAME}:centos7
echo -e "${GREEN}✓ Tag criada: centos7${NC}"

docker tag ${DOCKER_USERNAME}/${IMAGE_NAME}:latest ${DOCKER_USERNAME}/${IMAGE_NAME}:php8.0
echo -e "${GREEN}✓ Tag criada: php8.0${NC}"

docker tag ${DOCKER_USERNAME}/${IMAGE_NAME}:latest ${DOCKER_USERNAME}/${IMAGE_NAME}:centos7-php8.0
echo -e "${GREEN}✓ Tag criada: centos7-php8.0${NC}"

# 4. Push para Docker Hub
echo ""
echo -e "${BLUE}4️⃣ Enviando imagens para Docker Hub...${NC}"
echo -e "${YELLOW}⏳ Isso pode levar alguns minutos...${NC}"

# Array de tags para push
TAGS=(
    "latest"
    "${VERSION}"
    "${VERSION_MINOR}"
    "${VERSION_MAJOR}"
    "centos7"
    "php8.0"
    "centos7-php8.0"
)

# Push de cada tag
for TAG in "${TAGS[@]}"; do
    echo -e "${BLUE}📤 Enviando ${DOCKER_USERNAME}/${IMAGE_NAME}:${TAG}...${NC}"
    if docker push ${DOCKER_USERNAME}/${IMAGE_NAME}:${TAG}; then
        echo -e "${GREEN}✓ Tag ${TAG} enviada com sucesso${NC}"
    else
        echo -e "${RED}❌ Erro ao enviar tag ${TAG}${NC}"
    fi
done

# 5. Verificar imagens locais
echo ""
echo -e "${BLUE}5️⃣ Imagens locais criadas:${NC}"
docker images ${DOCKER_USERNAME}/${IMAGE_NAME}

# 6. Resumo
echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║              PUBLICAÇÃO CONCLUÍDA COM SUCESSO!             ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}📦 Imagem publicada:${NC} ${DOCKER_USERNAME}/${IMAGE_NAME}"
echo -e "${BLUE}🏷️  Tags disponíveis:${NC}"
for TAG in "${TAGS[@]}"; do
    echo -e "   - ${TAG}"
done
echo ""
echo -e "${BLUE}🔗 Docker Hub:${NC} https://hub.docker.com/r/${DOCKER_USERNAME}/${IMAGE_NAME}"
echo ""
echo -e "${BLUE}💡 Para usar a imagem:${NC}"
echo -e "   docker pull ${DOCKER_USERNAME}/${IMAGE_NAME}:latest"
echo -e "   docker run -d -p 8080:80 ${DOCKER_USERNAME}/${IMAGE_NAME}:latest"
echo ""
echo -e "${BLUE}💡 No docker-compose.yml:${NC}"
echo -e "   image: ${DOCKER_USERNAME}/${IMAGE_NAME}:${VERSION}"
echo ""

# Perguntar se deseja limpar imagens locais antigas
echo ""
read -p "Deseja limpar imagens Docker não utilizadas? (s/N): " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Ss]$ ]]; then
    echo -e "${BLUE}🧹 Limpando imagens não utilizadas...${NC}"
    docker image prune -f
    echo -e "${GREEN}✓ Limpeza concluída${NC}"
fi

echo ""
echo -e "${GREEN}🎉 Processo finalizado!${NC}"
echo ""

