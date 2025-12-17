# Frontend Setup Guide - Altar Server Recruitment System

## Color Palette
- Primary: #647FBC (Blue)
- Secondary: #91ADC8 (Light Blue)
- Accent: #AED6CF (Mint)
- Light: #FAFDD6 (Cream)

## Step 1: Initialize Project

Open Terminal in `C:\Users\win\Documents\churchfron` and run:

```bash
# Initialize with npm (select Vue when prompted)
npm create vite@latest . -- --template vue

# Install dependencies
npm install

# Install additional packages
npm install vue-router pinia axios
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

## Step 2: Create Project Structure

Create these folders and files:

```
churchfron/
├── src/
│   ├── assets/
│   ├── components/
│   │   ├── Navbar.vue
│   │   ├── Sidebar.vue
│   │   ├── LoadingSpinner.vue
│   │   └── Modal.vue
│   ├── views/
│   │   ├── Login.vue
│   │   ├── Dashboard.vue
│   │   ├── Batches.vue
│   │   ├── Aspirants.vue
│   │   ├── Attendance.vue
│   │   ├── Reports.vue
│   │   └── Profile.vue
│   ├── stores/
│   │   ├── auth.js
│   │   ├── batch.js
│   │   └── aspirant.js
│   ├── router/
│   │   └── index.js
│   ├── services/
│   │   └── api.js
│   ├── App.vue
│   └── main.js
├── tailwind.config.js
├── vite.config.js
└── package.json
```

## Step 3: Configure Files

I'll provide all the complete code files next. Save each file in the correct location.

Would you like me to create all the files as a downloadable package, or would you prefer to:
1. Switch to the churchfron workspace in VS Code (File → Open Folder → select churchfron)
2. Then I can create all files directly

Which option would you prefer?
