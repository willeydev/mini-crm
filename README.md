
# Desafio Técnico – Mini CRM de Contatos

API REST em Laravel para gerenciar contatos e acompanhar, em tempo real, a evolução do score desses contatos quando um processamento assíncrono for executado.

# Instalação

1 - Clone o repositório

2 - Execute: composer install

3 - Execute: ./vendor/bin/sail npm install

4 - Execute: ./vendor/bin/sail npm run dev

5 - Execute: ./vendor/bin/sail artisan migrate

6 - Execute: ./vendor/bin/sail up

7 - Execute: ./vendor/bin/sail artisan queue:work --queue=contacts

8 - Execute: ./vendor/bin/sail artisan reverb:start

9 - Abra no navegador o endereço: http://localhost/broadcast-test

10 - Utilize os endpoints abaixo para manipualar os contatos e processar o score

11 - Para executar testes automatizados use: sail artisan test

### Endpoints CRUDc

| Método | Rota                      | Ação                     |
|--------|---------------------------|--------------------------|
| POST   | `/api/contacts`           | Criar contato            |
| GET    | `/api/contacts`           | Listar contatos          |
| GET    | `/api/contacts/{id}`      | Mostrar contato          |
| PUT    | `/api/contacts/{id}`      | Atualizar contato        |
| DELETE | `/api/contacts/{id}`      | Excluir contato (soft)   |

### Fluxo Processar Score

1. Endpoint
   POST /api/contacts/{id}/process-score