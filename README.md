# 🐘 TechWatch Pro - PHP Fundamentals Project

Este projeto demonstra conceitos fundamentais do PHP para estudantes iniciantes, convertendo uma landing page HTML estática em uma aplicação PHP dinâmica.

## 📁 Estrutura do Projeto

```
lesson2/
├── assets/                 # Recursos estáticos (CSS, imagens, vídeos)
│   ├── css/               # Arquivos de estilo separados
│   ├── images/            # Logotipos e imagens
│   └── videos/            # Vídeos de demonstração
├── includes/              # Arquivos de inclusão PHP
│   ├── header.php         # Cabeçalho da página
│   └── footer.php         # Rodapé da página
├── php/                   # Arquivos de configuração PHP
│   ├── config.php         # Configurações e dados
│   └── functions.php      # Funções personalizadas
├── index.php              # Página principal (PHP)
├── demo.php               # Página de demonstração dos conceitos
├── index.html             # Versão HTML original (para comparação)
└── README_PHP.md          # Este arquivo
```

## 🎯 Conceitos PHP Demonstrados

### 1. **Variáveis e Constantes**

- `$variavel` - Variáveis que podem ser alteradas
- `define('CONSTANTE', 'valor')` - Constantes que não podem ser alteradas
- Escopo de variáveis (global, local)

### 2. **Arrays (Matrizes)**

- **Array Indexado**: `$array = [1, 2, 3]`
- **Array Associativo**: `$array = ['chave' => 'valor']`
- **Array Multidimensional**: Arrays dentro de arrays

### 3. **Estruturas de Controle**

- **Condicionais**: `if`, `elseif`, `else`
- **Loops**: `for`, `foreach`, `while`
- **Switch**: Para múltiplas condições

### 4. **Funções**

- Definição de funções personalizadas
- Parâmetros e valores de retorno
- Parâmetros padrão
- Funções com número variável de argumentos

### 5. **Manipulação de Strings**

- Concatenação com `.`
- Funções: `strlen()`, `strtoupper()`, `str_replace()`
- Interpolação de variáveis em strings

### 6. **Includes e Requires**

- `include` e `require` para modularização
- Diferença entre `include` e `require`
- `include_once` e `require_once`

### 7. **Funções de Array**

- `count()`, `array_sum()`, `array_column()`
- `foreach` para iteração
- Ordenação com `uasort()`

### 8. **Data e Hora**

- `date()` para formatação
- `time()` para timestamp
- Classe `DateTime` para manipulação avançada

## 🚀 Como Executar

### Pré-requisitos

- PHP 7.4 ou superior
- Servidor web (Apache, Nginx) ou PHP built-in server

### Opção 1: Servidor PHP Built-in

```bash
# Navegar para o diretório do projeto
cd lesson2

# Iniciar servidor PHP
php -S localhost:8000

# Acessar no navegador
http://localhost:8000
```

### Opção 2: XAMPP/WAMP/MAMP

1. Copiar projeto para pasta `htdocs` (XAMPP) ou `www` (WAMP)
2. Acessar: `http://localhost/lesson2`

## 📖 Páginas Disponíveis

### 1. **index.php** - Página Principal

- Landing page dinâmica com conteúdo gerado por PHP
- Demonstra includes, loops, condicionais
- Navegação dinâmica
- Preços calculados dinamicamente

### 2. **demo.php** - Demonstração de Conceitos

- Página educativa mostrando código PHP e saída
- Exemplos práticos de todos os conceitos
- Ideal para aprendizado passo a passo

## 🔧 Arquivos Principais

### `php/config.php`

```php
// Constantes do site
define('SITE_NAME', 'TechWatch Pro');

// Variáveis globais
$site_version = '2.0';

// Arrays de dados
$features = [
    ['icon' => '⌚', 'title' => 'Design Premium'],
    // ...
];
```

### `includes/header.php`

```php
// Cabeçalho reutilizável
require_once 'php/config.php';
?>
<!DOCTYPE html>
<html>
<!-- HTML do cabeçalho -->
```

### `php/functions.php`

```php
// Funções personalizadas
function formatPrice($price) {
    return '$' . number_format($price, 0);
}
```

## 🎓 Exercícios para Estudantes

### Iniciante

1. Modifique as constantes em `config.php`
2. Adicione uma nova característica ao array `$features`
3. Crie uma nova função para calcular impostos

### Intermediário

1. Adicione validação de formulário
2. Implemente sistema de sessões
3. Crie uma página de contato dinâmica

### Avançado

1. Conecte com banco de dados
2. Implemente sistema de login
3. Adicione upload de arquivos

## 🔍 Comparação HTML vs PHP

| Aspecto      | HTML (Estático) | PHP (Dinâmico) |
| ------------ | --------------- | -------------- |
| Conteúdo     | Fixo            | Dinâmico       |
| Reutilização | Copy/paste      | Includes       |
| Dados        | Hardcoded       | Arrays/BD      |
| Lógica       | JavaScript      | Server-side    |
| SEO          | Limitado        | Flexível       |

## 📚 Recursos Adicionais

- [PHP Manual Oficial](https://www.php.net/manual/pt_BR/)
- [W3Schools PHP](https://www.w3schools.com/php/)
- [PHP: The Right Way](https://phptherightway.com/)

## 🤝 Contribuindo

Este projeto é educativo. Sugestões de melhorias são bem-vindas:

1. Fork o projeto
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Push para a branch
5. Abra um Pull Request

## 📄 Licença

Projeto educativo para fins de aprendizado.

---

**Desenvolvido para demonstrar conceitos fundamentais do PHP de forma prática e didática.**
