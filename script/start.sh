#!/bin/bash

# Script de inicialização do ambiente Docker
# Autor: Kobori
# Descrição: Inicia o ambiente CentOS + Apache + PHP + MySQL + phpMyAdmin

# Cores
BLUE='\033[0;34m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}"
echo "╔════════════════════════════════════════════════════════════╗"
echo "║     Servidor CentOS - Ambiente de Desenvolvimento         ║"
echo "║     CentOS 7 + Apache + PHP 8.0 + MySQL 8.0               ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo -e "${NC}"

# Verificar se Docker está instalado
if ! command -v docker &> /dev/null; then
    echo -e "${RED}❌ Docker não está instalado!${NC}"
    echo "Por favor, instale o Docker primeiro: https://docs.docker.com/get-docker/"
    exit 1
fi

# Verificar se Docker Compose está instalado
if ! command -v docker-compose &> /dev/null; then
    echo -e "${RED}❌ Docker Compose não está instalado!${NC}"
    echo "Por favor, instale o Docker Compose primeiro: https://docs.docker.com/compose/install/"
    exit 1
fi

echo -e "${GREEN}✓ Docker instalado${NC}"
echo -e "${GREEN}✓ Docker Compose instalado${NC}"
echo ""

# Verificar se os containers já estão rodando
if docker-compose ps | grep -q "Up"; then
    echo -e "${YELLOW}⚠️  Containers já estão rodando!${NC}"
    echo ""
    read -p "Deseja reiniciar os containers? (s/N): " -n 1 -r
    echo ""
    if [[ $REPLY =~ ^[Ss]$ ]]; then
        echo -e "${BLUE}🔄 Reiniciando containers...${NC}"
        docker-compose restart
    else
        echo -e "${GREEN}✓ Mantendo containers em execução${NC}"
    fi
else
    # Verificar se as imagens precisam ser construídas
    if ! docker images | grep -q "servidor-centos"; then
        echo -e "${BLUE}🏗️  Construindo imagens Docker (primeira execução)...${NC}"
        echo -e "${YELLOW}⏳ Isso pode levar alguns minutos...${NC}"
        docker-compose build
        echo ""
    fi

    # Iniciar containers
    echo -e "${BLUE}🚀 Iniciando containers...${NC}"
    docker-compose up -d
    
    # Aguardar containers iniciarem
    echo -e "${YELLOW}⏳ Aguardando serviços iniciarem...${NC}"
    sleep 5
fi

echo ""
echo -e "${GREEN}✓ Ambiente iniciado com sucesso!${NC}"
echo ""

# Verificar status dos containers
echo -e "${BLUE}📊 Status dos containers:${NC}"
docker-compose ps
echo ""

# Informações de acesso
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                  INFORMAÇÕES DE ACESSO                     ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "  ${BLUE}🌐 Aplicação Web:${NC}     http://localhost:8080"
echo -e "  ${BLUE}🗄️  phpMyAdmin:${NC}        http://localhost:8081"
echo -e "  ${BLUE}💾 MySQL:${NC}             localhost:3306"
echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                  CREDENCIAIS DO MYSQL                      ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "  ${BLUE}Root:${NC}"
echo -e "    Usuário: root"
echo -e "    Senha:   root_password"
echo ""
echo -e "  ${BLUE}Aplicação:${NC}"
echo -e "    Usuário: app_user"
echo -e "    Senha:   app_password"
echo -e "    Database: app_database"
echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                    COMANDOS ÚTEIS                          ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "  ${BLUE}Parar containers:${NC}         docker-compose stop"
echo -e "  ${BLUE}Iniciar containers:${NC}       docker-compose start"
echo -e "  ${BLUE}Reiniciar containers:${NC}     docker-compose restart"
echo -e "  ${BLUE}Ver logs:${NC}                 docker-compose logs -f"
echo -e "  ${BLUE}Acessar CentOS:${NC}           docker exec -it centos-apache-php bash"
echo -e "  ${BLUE}Acessar MySQL:${NC}            docker exec -it mysql-server mysql -u root -proot_password"
echo -e "  ${BLUE}Parar e remover tudo:${NC}     docker-compose down"
echo ""
echo -e "  ${YELLOW}💡 Dica: Use 'make help' para ver mais comandos disponíveis${NC}"
echo ""

# Testar conectividade
echo -e "${BLUE}🔍 Testando conectividade...${NC}"

# Testar Web Server
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8080 | grep -q "200"; then
    echo -e "  ${GREEN}✓ Web Server: OK${NC}"
else
    echo -e "  ${YELLOW}⏳ Web Server: Aguardando...${NC}"
fi

# Testar phpMyAdmin
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8081 | grep -q "200"; then
    echo -e "  ${GREEN}✓ phpMyAdmin: OK${NC}"
else
    echo -e "  ${YELLOW}⏳ phpMyAdmin: Aguardando...${NC}"
fi

# Testar MySQL
if docker exec mysql-server mysqladmin -u root -proot_password ping 2>/dev/null | grep -q "alive"; then
    echo -e "  ${GREEN}✓ MySQL: OK${NC}"
else
    echo -e "  ${YELLOW}⏳ MySQL: Aguardando...${NC}"
fi

echo ""
echo -e "${GREEN}🎉 Ambiente pronto para uso!${NC}"
echo ""

