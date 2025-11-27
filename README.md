# 🌐 TechWatch Pro - HTML Landing Page

Uma landing page moderna e responsiva para um smartwatch revolucionário, desenvolvida com HTML5, CSS3 e design responsivo.

## 📁 Estrutura do Projeto

```
lesson2/
├── assets/
│   ├── css/                # Arquivos CSS separados por componente
│   │   ├── base.css        # Estilos base e reset
│   │   ├── header.css      # Estilos do cabeçalho
│   │   ├── hero.css        # Seção principal
│   │   ├── features.css    # Seção de características
│   │   ├── video.css       # Seção de vídeo
│   │   ├── pricing.css     # Seção de preços
│   │   └── responsive.css  # Media queries
│   ├── images/
│   │   └── techwatch-logo.svg  # Logo em SVG
│   └── videos/
│       └── sample-demo.mp4     # Vídeo de demonstração
├── index.html              # Página principal
└── README.md               # Este arquivo
```

## 🎯 Características

### ✨ Design Moderno

- Layout responsivo que se adapta a todos os dispositivos
- Gradientes modernos e animações suaves
- Tipografia elegante e hierarquia visual clara

### 📱 Responsividade

- Design mobile-first
- Breakpoints otimizados para tablets e desktops
- Navegação adaptável para dispositivos móveis

### 🎨 CSS Organizado

- Arquivos CSS separados por componente
- Código limpo e bem comentado
- Uso de CSS Grid e Flexbox

### 🎬 Mídia Rica

- Logo personalizado em SVG (escalável)
- Vídeo HTML5 com controles nativos
- Otimizado para carregamento rápido

## 🚀 Como Usar

### Opção 1: Abrir Diretamente

Simplesmente abra o arquivo `index.html` em qualquer navegador moderno.

### Opção 2: Servidor Local

```bash
# Usando Python (se instalado)
python -m http.server 8000

# Usando Node.js (se instalado)
npx serve .

# Usando PHP (se instalado)
php -S localhost:8000
```

## 📋 Seções da Página

### 1. **Header Fixo**

- Logo da empresa
- Menu de navegação responsivo
- Efeito de sombra ao rolar

### 2. **Hero Section**

- Título impactante com gradiente
- Formulário de captura de email
- Call-to-action destacado

### 3. **Features**

- Grid responsivo de características
- Ícones emoji para visual amigável
- Cards com hover effects

### 4. **Vídeo Demo**

- Player HTML5 nativo
- Controles personalizados
- Autoplay silencioso

### 5. **Pricing**

- Três planos de preços
- Card destacado (Premium)
- Hover effects interativos

### 6. **Footer**

- Informações de copyright
- Links institucionais

## 🎨 Paleta de Cores

```css
/* Cores Principais */
--primary-blue: #667eea
--primary-purple: #764ba2
--accent-cyan: #00d4ff
--dark-navy: #1a1a2e
--light-gray: #f4f4f4
--text-gray: #666
```

## 📱 Breakpoints Responsivos

```css
/* Mobile First */
@media (max-width: 480px) {
  /* Mobile pequeno */
}
@media (max-width: 768px) {
  /* Tablet */
}
@media (min-width: 769px) {
  /* Desktop */
}
```

## 🛠️ Tecnologias Utilizadas

- **HTML5**: Estrutura semântica moderna
- **CSS3**: Estilos avançados com Grid e Flexbox
- **SVG**: Gráficos vetoriais escaláveis
- **HTML5 Video**: Player de vídeo nativo
- **CSS Animations**: Transições e hover effects

## 📊 Performance

- ✅ Carregamento rápido
- ✅ Otimizado para SEO
- ✅ Acessibilidade (WCAG)
- ✅ Cross-browser compatibility
- ✅ Mobile-friendly

## 🔧 Personalização

### Alterar Cores

Edite as variáveis CSS em `assets/css/base.css`:

```css
:root {
  --primary-color: #667eea;
  --secondary-color: #764ba2;
  --accent-color: #00d4ff;
}
```

### Adicionar Seções

1. Crie o HTML na `index.html`
2. Adicione os estilos em um novo arquivo CSS
3. Importe o CSS no `<head>`

### Trocar Conteúdo

- **Textos**: Edite diretamente no `index.html`
- **Imagens**: Substitua os arquivos em `assets/images/`
- **Vídeo**: Substitua o arquivo em `assets/videos/`

## 📈 SEO Otimizado

- Meta tags apropriadas
- Estrutura HTML semântica
- Alt text em imagens
- Títulos hierárquicos (h1, h2, h3)
- URLs amigáveis

## 🌐 Compatibilidade

| Navegador | Versão Mínima |
| --------- | ------------- |
| Chrome    | 60+           |
| Firefox   | 55+           |
| Safari    | 12+           |
| Edge      | 79+           |

## 📄 Licença

Este projeto é para fins educacionais e de demonstração.

---

**Desenvolvido com ❤️ para demonstrar boas práticas de desenvolvimento web front-end.**
