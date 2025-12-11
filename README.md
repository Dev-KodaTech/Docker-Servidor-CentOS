# 🐳 Servidor CentOS com Docker

Ambiente de desenvolvimento completo com CentOS 7, Apache, PHP 8.0, MySQL 8.0 e phpMyAdmin.

## 📦 Componentes

- **CentOS 7**: Sistema operacional base
- **Apache 2.4**: Servidor web
- **PHP 8.0**: Linguagem de programação com extensões essenciais
- **MySQL 8.0**: Banco de dados relacional
- **phpMyAdmin**: Interface web para gerenciamento do MySQL

## 🚀 Instalação e Uso

### Pré-requisitos

- Docker instalado
- Docker Compose instalado

### 1. Construir e iniciar os containers

```bash
# Construir as imagens
docker-compose build

# Iniciar os containers
docker-compose up -d
```

### 2. Verificar status dos containers

```bash
docker-compose ps
```

### 3. Acessar os serviços

- **Aplicação Web**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
- **MySQL**: localhost:3306

## 🔑 Credenciais de Acesso

### MySQL

**Root:**
- Usuário: `root`
- Senha: `root_password`

**Usuário da aplicação:**
- Usuário: `app_user`
- Senha: `app_password`
- Database: `app_database`

### phpMyAdmin

- Servidor: `mysql`
- Usuário: `root` ou `app_user`
- Senha: `root_password` ou `app_password`

## 📁 Estrutura de Diretórios

```
Servidor-Centos/
├── dockerfile              # Imagem customizada CentOS + Apache + PHP
├── docker-compose.yml      # Orquestração dos containers
├── www/                    # Arquivos da aplicação web
│   ├── index.php          # Página inicial com informações
│   └── phpinfo.php        # Informações completas do PHP
├── logs/                   # Logs do Apache
│   └── apache/
├── mysql/                  # Configurações do MySQL
│   ├── config/            # Arquivos de configuração
│   └── init/              # Scripts de inicialização
└── README.md              # Este arquivo
```

## 🛠️ Comandos Úteis

### Gerenciamento de Containers

```bash
# Iniciar containers
docker-compose up -d

# Parar containers
docker-compose stop

# Parar e remover containers
docker-compose down

# Ver logs
docker-compose logs -f

# Ver logs de um serviço específico
docker-compose logs -f webserver
docker-compose logs -f mysql
docker-compose logs -f phpmyadmin

# Reiniciar um serviço
docker-compose restart webserver
```

### Acesso aos Containers

```bash
# Acessar o container do CentOS
docker exec -it centos-apache-php bash

# Acessar o container do MySQL
docker exec -it mysql-server bash

# Executar comandos MySQL
docker exec -it mysql-server mysql -u root -proot_password
```

### Backup e Restore do MySQL

```bash
# Backup
docker exec mysql-server mysqldump -u root -proot_password app_database > backup.sql

# Restore
docker exec -i mysql-server mysql -u root -proot_password app_database < backup.sql
```

## 🔧 Configuração

### Alterar Portas

Edite o arquivo `docker-compose.yml` e modifique as portas conforme necessário:

```yaml
ports:
  - "8080:80"  # Porta do Apache
  - "8081:80"  # Porta do phpMyAdmin
  - "3306:3306"  # Porta do MySQL
```

### Alterar Credenciais

Edite as variáveis de ambiente no `docker-compose.yml`:

```yaml
environment:
  MYSQL_ROOT_PASSWORD: sua_senha_root
  MYSQL_DATABASE: seu_database
  MYSQL_USER: seu_usuario
  MYSQL_PASSWORD: sua_senha
```

### Adicionar Extensões PHP

Edite o `dockerfile` e adicione as extensões desejadas:

```dockerfile
RUN yum -y install php-nome-da-extensao
```

## 📝 Desenvolvimento

### Adicionar Arquivos PHP

Coloque seus arquivos PHP na pasta `www/`:

```bash
# Exemplo
echo "<?php echo 'Hello World'; ?>" > www/hello.php
```

Acesse: http://localhost:8080/hello.php

### Configurar Virtual Hosts

Crie um arquivo de configuração em `mysql/config/` ou modifique o `dockerfile` para incluir configurações personalizadas do Apache.

## 🐛 Troubleshooting

### Container não inicia

```bash
# Ver logs detalhados
docker-compose logs

# Reconstruir imagens
docker-compose build --no-cache
docker-compose up -d
```

### Erro de permissão nos arquivos

```bash
# Ajustar permissões
chmod -R 755 www/
```

### MySQL não conecta

```bash
# Verificar se o container está rodando
docker-compose ps

# Verificar logs do MySQL
docker-compose logs mysql

# Testar conexão
docker exec -it mysql-server mysql -u root -proot_password -e "SELECT 1"
```

### Porta já em uso

```bash
# Verificar portas em uso
lsof -i :8080
lsof -i :8081
lsof -i :3306

# Alterar portas no docker-compose.yml
```

## 🔄 Atualizações

### Atualizar imagens

```bash
# Parar containers
docker-compose down

# Atualizar imagens
docker-compose pull

# Reconstruir
docker-compose build --no-cache

# Iniciar
docker-compose up -d
```

## 📊 Monitoramento

### Ver uso de recursos

```bash
# Estatísticas dos containers
docker stats

# Uso de disco
docker system df
```

## 🧹 Limpeza

### Remover tudo

```bash
# Parar e remover containers, redes e volumes
docker-compose down -v

# Remover imagens não utilizadas
docker image prune -a
```

## 📚 Extensões PHP Incluídas

- php-cli
- php-common
- php-mysqlnd (MySQL Native Driver)
- php-pdo
- php-gd (Manipulação de imagens)
- php-mbstring (Multibyte String)
- php-xml
- php-json
- php-curl
- php-zip
- php-intl (Internacionalização)
- php-opcache (Cache de bytecode)

## 🔐 Segurança

⚠️ **IMPORTANTE**: Este ambiente é para desenvolvimento local. Para produção:

1. Altere todas as senhas padrão
2. Configure SSL/TLS
3. Implemente firewall
4. Desabilite o phpMyAdmin ou proteja com autenticação adicional
5. Configure backups automáticos
6. Mantenha as imagens atualizadas

## 📄 Licença

Este projeto é livre para uso pessoal e comercial.

## 🤝 Contribuições

Sinta-se à vontade para melhorar este ambiente!

---

**Desenvolvido com ❤️ usando Docker**

