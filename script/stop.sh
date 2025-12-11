#!/bin/bash

# Script para parar o ambiente Docker
# Autor: Kobori

# Cores
BLUE='\033[0;34m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}"
echo "╔════════════════════════════════════════════════════════════╗"
echo "║          Parando Ambiente de Desenvolvimento               ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo -e "${NC}"

# Verificar se há containers rodando
if ! docker-compose ps | grep -q "Up"; then
    echo -e "${YELLOW}⚠️  Nenhum container está rodando!${NC}"
    exit 0
fi

echo -e "${BLUE}🛑 Parando containers...${NC}"
docker-compose stop

echo ""
echo -e "${GREEN}✓ Containers parados com sucesso!${NC}"
echo ""

# Perguntar se deseja remover os containers
read -p "Deseja remover os containers também? (s/N): " -n 1 -r
echo ""

if [[ $REPLY =~ ^[Ss]$ ]]; then
    echo -e "${BLUE}🗑️  Removendo containers...${NC}"
    docker-compose down
    echo -e "${GREEN}✓ Containers removidos!${NC}"
    
    # Perguntar se deseja remover os volumes
    read -p "Deseja remover os volumes (dados do MySQL)? (s/N): " -n 1 -r
    echo ""
    
    if [[ $REPLY =~ ^[Ss]$ ]]; then
        echo -e "${RED}⚠️  ATENÇÃO: Isso irá apagar todos os dados do banco de dados!${NC}"
        read -p "Tem certeza? (s/N): " -n 1 -r
        echo ""
        
        if [[ $REPLY =~ ^[Ss]$ ]]; then
            docker-compose down -v
            echo -e "${GREEN}✓ Volumes removidos!${NC}"
        else
            echo -e "${YELLOW}✓ Volumes mantidos${NC}"
        fi
    fi
fi

echo ""
echo -e "${GREEN}🎉 Processo concluído!${NC}"
echo ""

