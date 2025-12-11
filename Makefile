# Makefile para gerenciar o ambiente Docker
# Uso: make [comando]

.PHONY: help build up down restart logs clean status shell shell-mysql backup restore

# Cores para output
BLUE=\033[0;34m
GREEN=\033[0;32m
RED=\033[0;31m
NC=\033[0m # No Color

help: ## Mostra esta mensagem de ajuda
	@echo "$(BLUE)Comandos disponíveis:$(NC)"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  $(GREEN)%-15s$(NC) %s\n", $$1, $$2}'

build: ## Constrói as imagens Docker
	@echo "$(BLUE)Construindo imagens...$(NC)"
	docker-compose build --no-cache

up: ## Inicia os containers
	@echo "$(BLUE)Iniciando containers...$(NC)"
	docker-compose up -d
	@echo "$(GREEN)Containers iniciados!$(NC)"
	@echo "Aplicação: http://localhost:8080"
	@echo "phpMyAdmin: http://localhost:8081"

down: ## Para e remove os containers
	@echo "$(BLUE)Parando containers...$(NC)"
	docker-compose down
	@echo "$(GREEN)Containers parados!$(NC)"

restart: ## Reinicia os containers
	@echo "$(BLUE)Reiniciando containers...$(NC)"
	docker-compose restart
	@echo "$(GREEN)Containers reiniciados!$(NC)"

logs: ## Mostra os logs dos containers
	docker-compose logs -f

logs-web: ## Mostra os logs do servidor web
	docker-compose logs -f webserver

logs-mysql: ## Mostra os logs do MySQL
	docker-compose logs -f mysql

logs-phpmyadmin: ## Mostra os logs do phpMyAdmin
	docker-compose logs -f phpmyadmin

status: ## Mostra o status dos containers
	@echo "$(BLUE)Status dos containers:$(NC)"
	@docker-compose ps

shell: ## Acessa o shell do container CentOS
	@echo "$(BLUE)Acessando container CentOS...$(NC)"
	docker exec -it centos-apache-php bash

shell-mysql: ## Acessa o shell do MySQL
	@echo "$(BLUE)Acessando MySQL...$(NC)"
	docker exec -it mysql-server mysql -u root -proot_password

clean: ## Remove containers, volumes e imagens
	@echo "$(RED)ATENÇÃO: Isso irá remover todos os containers, volumes e imagens!$(NC)"
	@echo "Pressione Ctrl+C para cancelar ou Enter para continuar..."
	@read confirm
	docker-compose down -v
	docker system prune -af
	@echo "$(GREEN)Limpeza concluída!$(NC)"

backup: ## Faz backup do banco de dados
	@echo "$(BLUE)Fazendo backup do banco de dados...$(NC)"
	@mkdir -p backups
	docker exec mysql-server mysqldump -u root -proot_password --all-databases > backups/backup_$$(date +%Y%m%d_%H%M%S).sql
	@echo "$(GREEN)Backup concluído!$(NC)"

restore: ## Restaura o banco de dados (use: make restore FILE=backup.sql)
	@if [ -z "$(FILE)" ]; then \
		echo "$(RED)Erro: Especifique o arquivo de backup$(NC)"; \
		echo "Uso: make restore FILE=backups/backup_20240101_120000.sql"; \
		exit 1; \
	fi
	@echo "$(BLUE)Restaurando banco de dados...$(NC)"
	docker exec -i mysql-server mysql -u root -proot_password < $(FILE)
	@echo "$(GREEN)Restore concluído!$(NC)"

install: build up ## Instalação completa (build + up)
	@echo "$(GREEN)Instalação concluída!$(NC)"
	@echo "Acesse: http://localhost:8080"

test: ## Testa a conexão com os serviços
	@echo "$(BLUE)Testando serviços...$(NC)"
	@echo -n "Web Server: "
	@curl -s -o /dev/null -w "%{http_code}" http://localhost:8080 | grep -q "200" && echo "$(GREEN)OK$(NC)" || echo "$(RED)FAIL$(NC)"
	@echo -n "phpMyAdmin: "
	@curl -s -o /dev/null -w "%{http_code}" http://localhost:8081 | grep -q "200" && echo "$(GREEN)OK$(NC)" || echo "$(RED)FAIL$(NC)"
	@echo -n "MySQL: "
	@docker exec mysql-server mysqladmin -u root -proot_password ping 2>/dev/null | grep -q "alive" && echo "$(GREEN)OK$(NC)" || echo "$(RED)FAIL$(NC)"

stats: ## Mostra estatísticas de uso dos containers
	docker stats --no-stream

update: ## Atualiza as imagens Docker
	@echo "$(BLUE)Atualizando imagens...$(NC)"
	docker-compose pull
	docker-compose build --no-cache
	@echo "$(GREEN)Atualização concluída!$(NC)"

