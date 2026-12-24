<style>
    /* ESTABILIZACIÓN TOTAL */
    html, body { height: 100%; margin: 0 !important; padding: 0 !important; }

    /* Ajuste para el contenedor de Laravel Breeze/Jetstream si existe */
    .min-h-screen { min-height: 100vh !important; display: flex; flex-direction: column; }

    /* Forzamos a todos los contenedores padres a ocupar el 100% sin padding */
    main, .py-12, .py-6, .max-w-7xl, .mx-auto, .sm\:px-6, .lg\:px-8 { 
        max-width: none !important; 
        padding: 0 !important; 
        margin: 0 !important;
        width: 100% !important;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .pos-main-wrapper {
        flex-grow: 1;
        width: 100%;
        display: flex;
        background: #f1f5f9;
        flex-direction: row;
        overflow: hidden;
        height: calc(100vh - 65px);
    }

    /* Estilos para Mobile (Tabs) */
    .mobile-tabs { display: none; }

    @media (max-width: 1024px) {
        .pos-main-wrapper { 
            flex-direction: column; 
            height: calc(100vh - 120px);
            overflow: hidden;
        }
        .catalog-section, .billing-section { 
            width: 100% !important; 
            height: 100% !important;
            display: none;
            padding-bottom: 80px; /* Espacio para que no tape la barra inferior */
        }
        .catalog-section.active, .billing-section.active { display: flex; }
        
        .mobile-tabs { 
            display: flex; 
            background: white; 
            border-top: 1px solid #e2e8f0;
            padding: 10px;
            gap: 10px;
            z-index: 50;
            position: fixed;
            bottom: 0;
            width: 100%;
            height: 70px; /* Altura fija para la barra */
        }
        .tab-btn {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            font-weight: 900;
            font-size: 10px;
            text-transform: uppercase;
            text-align: center;
            transition: all 0.2s;
        }
        .tab-btn.active { background: var(--primary-color, #0ea5e9); color: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .tab-btn:not(.active) { background: #f8fafc; color: #64748b; }
    }

    /* Área de Catálogo */
    .catalog-section {
        width: 65%;
        display: flex;
        flex-direction: column;
        background: #f8fafc;
        border-right: 2px solid #e2e8f0;
        height: 100%;
    }

    .catalog-scroll {
        flex-grow: 1;
        overflow-y: auto;
        padding: 20px;
        scroll-behavior: smooth;
    }

    /* Área de Facturación */
    .billing-section {
        width: 35%;
        display: flex;
        flex-direction: column;
        background: white;
        height: 100%;
        box-shadow: -4px 0 15px rgba(0,0,0,0.05);
        z-index: 10;
    }

    .cart-items-scroll {
        flex-grow: 1;
        overflow-y: auto;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Grid de Productos */
    .pos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }

    @media (max-width: 640px) {
        .pos-grid { grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 10px; }
        .product-card { height: 180px !important; }
        .product-name { font-size: 9px !important; height: 30px !important; }
        .price-bubble { font-size: 0.7rem !important; padding: 2px 8px !important; }
    }

    .product-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        transition: all 0.2s ease;
        height: 215px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .product-card.out-of-stock {
        filter: grayscale(100%);
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .product-card:hover:not(.out-of-stock) {
        border-color: var(--primary-color, #0ea5e9);
        transform: translateY(-4px);
        /* Opcional: shadow dinámico es difícil, dejamos shadow predeterminado leve */
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .product-name {
        font-size: 10px;
        font-weight: 900;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: -0.025em;
        line-height: 1.2;
        text-align: center;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 8px;
    }

    .price-bubble {
        background: var(--primary-color, #0ea5e9);
        color: white;
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 900;
        font-size: 0.8rem;
    }

    .stock-bar {
        height: 4px;
        width: 100%;
        position: absolute;
        bottom: 0;
        left: 0;
    }

    .category-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 7px;
        font-weight: 900;
        text-transform: uppercase;
        color: #4b5563;
        border: 1px solid #e2e8f0;
        z-index: 5;
    }

    #ventaForm { height: 100%; width: 100%; display: flex; }

    /* MODAL DE ÉXITO GIGANTE */
    #successModal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1000;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-content {
        background: white;
        width: 100%;
        max-width: 600px;
        border-radius: 2rem;
        padding: 40px;
        text-align: center;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        transform: scale(0.9);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    #successModal.active .modal-content {
        transform: scale(1);
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: #10b981;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 50px;
        box-shadow: 0 0 0 15px rgba(16, 185, 129, 0.1);
        animation: pulse-green 2s infinite;
    }

    @keyframes pulse-green {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
        70% { box-shadow: 0 0 0 20px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .vuelto-container {
        background: #f8fafc;
        border: 2px dashed #e2e8f0;
        border-radius: 1.5rem;
        padding: 25px;
        margin: 30px 0;
    }

    .vuelto-amount {
        font-size: 4rem;
        font-weight: 900;
        color: #10b981;
        line-height: 1;
        display: block;
        margin-top: 10px;
    }

    /* MODAL QR ADMINISTRADOR */
    #qrAdminModal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1100;
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(10px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .qr-card {
        background: white;
        width: 100%;
        max-width: 450px;
        max-height: 90vh;
        border-radius: 2.5rem;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: slide-up 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        
        /* Ocultar barra de scroll pero mantener funcionalidad */
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE y Edge */
    }

    /* Ocultar barra de scroll para Chrome, Safari y Opera */
    .qr-card::-webkit-scrollbar {
        display: none;
    }

    @keyframes slide-up {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @media (max-width: 640px) {
        .qr-card { border-radius: 1.5rem; max-height: 95vh; }
        .qr-header { padding: 20px; }
        .qr-body { padding: 25px; }
        .qr-image-admin { width: 160px; height: 160px; }
    }

    .qr-header {
        background: linear-gradient(135deg, #742284 0%, #3d104a 100%);
        padding: 30px;
        text-align: center;
        color: white;
    }

    .qr-body {
        padding: 40px;
        text-align: center;
    }

    .qr-image-wrapper {
        background: white;
        padding: 20px;
        border-radius: 2rem;
        display: inline-block;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        margin-bottom: 25px;
        border: 2px solid #f1f5f9;
    }

    .qr-image-admin {
        width: 200px;
        height: 200px;
    }

    .ref-input-pos {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 1.2rem;
        padding: 15px 20px;
        width: 100%;
        text-align: center;
        font-size: 1.2rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-top: 20px;
        transition: all 0.3s;
    }

    .ref-input-pos:focus {
        border-color: #742284;
        background: white;
        box-shadow: 0 0 0 4px rgba(116, 34, 132, 0.1);
        outline: none;
    }
</style>
