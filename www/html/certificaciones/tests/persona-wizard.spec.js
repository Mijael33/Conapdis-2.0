// @ts-check
const { test, expect } = require('@playwright/test');

// Configuración base
const BASE_URL = 'http://certificaciones.test';
const LOGIN_URL = `${BASE_URL}/#/login`;
const PERSONA_REGISTRAR_URL = `${BASE_URL}/#/persona/discapacidad/registrar`;
const PERSONA_CONSULTAR_URL = `${BASE_URL}/#/persona/discapacidad/consultar`;

// Timeouts tolerantes para AngularJS
const TIMEOUTS = {
    selector: 30000,
    options: 15000,
    navigation: 30000,
    overlay: 60000,
    angularDigest: 2000
};

// Credenciales de prueba
const TEST_USER = {
    username: 'conapdis_dev',
    password: '123456'
};

// Helper: Esperar a que AngularJS termine
async function waitForAngular(page) {
    await page.waitForFunction(() => {
        const angular = window.angular;
        if (!angular) return true;
        const injector = angular.element(document.body).injector();
        if (!injector) return true;
        const $http = injector.get('$http');
        return $http.pendingRequests.length === 0;
    }, { timeout: TIMEOUTS.navigation }).catch(() => {});
    await page.waitForTimeout(TIMEOUTS.angularDigest);
}

// Helper: Realizar login
async function performLogin(page) {
    await page.goto(LOGIN_URL);
    await page.waitForLoadState('networkidle');
    await page.waitForTimeout(1000);
    
    const usernameInput = page.locator('input[name="username"]');
    if (await usernameInput.isVisible({ timeout: 5000 }).catch(() => false)) {
        await usernameInput.fill(TEST_USER.username);
        await page.locator('input[name="password"]').fill(TEST_USER.password);
        
        // Seleccionar jornada
        await page.waitForTimeout(1000);
        const jornadaSelect = page.locator('md-select[name="selecteJornada"]');
        await jornadaSelect.click();
        await page.waitForTimeout(500);
        
        const jornadaOption = page.locator('md-option:has-text("Registro PCD")');
        if (await jornadaOption.isVisible({ timeout: 5000 }).catch(() => false)) {
            await jornadaOption.click();
        } else {
            await page.locator('md-option').first().click();
        }
        await page.waitForTimeout(500);
        
        await page.locator('md-button:has-text("Login")').click();
        await page.waitForLoadState('networkidle');
        await page.waitForTimeout(2000);
    }
}

// Helper: Esperar opciones en selector
async function waitForSelectOptions(page, selectorName, minOptions = 1) {
    await page.locator(`md-select[name="${selectorName}"]`).click();
    await page.waitForTimeout(500);
    
    await page.waitForFunction((min) => {
        const options = document.querySelectorAll('md-select-menu md-option');
        return options.length >= min;
    }, minOptions, { timeout: TIMEOUTS.options }).catch(() => {});
    
    const options = page.locator('md-select-menu md-option');
    return await options.count();
}

test.describe('Wizard Persona - Pruebas de Selectores', () => {
    
    test.beforeEach(async ({ page }) => {
        await performLogin(page);
    });

    test('Tab 0 - Selectores de ubicación cargan en cascada', async ({ page }) => {
        await page.goto(PERSONA_REGISTRAR_URL);
        await page.waitForLoadState('networkidle');
        await page.waitForSelector('.loading-overlay', { state: 'hidden', timeout: TIMEOUTS.overlay }).catch(() => {});
        await waitForAngular(page);
        
        // Forzar carga de catálogos haciendo clic en tab
        const tab0 = page.locator('md-tab-item:has-text("Información Básica")');
        if (await tab0.isVisible({ timeout: 5000 }).catch(() => false)) {
            await tab0.click();
            await waitForAngular(page);
        }
        
        // Verificar selectores visibles
        await expect(page.locator('md-select[name="pais"]')).toBeVisible({ timeout: TIMEOUTS.selector });
        
        // País
        const paisCount = await waitForSelectOptions(page, 'pais');
        expect(paisCount).toBeGreaterThan(0);
        console.log(`✓ Países: ${paisCount}`);
        
        await page.locator('md-option:has-text("Venezuela")').click();
        await waitForAngular(page);
        
        // Estado
        const estadoCount = await waitForSelectOptions(page, 'estado');
        expect(estadoCount).toBeGreaterThan(0);
        console.log(`✓ Estados: ${estadoCount}`);
        
        await page.locator('md-select-menu md-option').first().click();
        await waitForAngular(page);
        
        // Municipio
        const municipioCount = await waitForSelectOptions(page, 'municipio');
        expect(municipioCount).toBeGreaterThan(0);
        console.log(`✓ Municipios: ${municipioCount}`);
        
        await page.locator('md-select-menu md-option').first().click();
        await waitForAngular(page);
        
        // Parroquia
        const parroquiaCount = await waitForSelectOptions(page, 'parroquia');
        expect(parroquiaCount).toBeGreaterThan(0);
        console.log(`✓ Parroquias: ${parroquiaCount}`);
        
        await page.locator('md-select-menu md-option').first().click();
        await waitForAngular(page);
        
        // Sector
        const sectorCount = await waitForSelectOptions(page, 'sector');
        expect(sectorCount).toBeGreaterThan(0);
        console.log(`✓ Sectores: ${sectorCount}`);
    });

    test('Tab 0 - Selectores de Sexo y Género cargan', async ({ page }) => {
        await page.goto(PERSONA_REGISTRAR_URL);
        await page.waitForLoadState('networkidle');
        await page.waitForSelector('.loading-overlay', { state: 'hidden', timeout: TIMEOUTS.overlay }).catch(() => {});
        await waitForAngular(page);
        
        const tab0 = page.locator('md-tab-item:has-text("Información Básica")');
        if (await tab0.isVisible({ timeout: 5000 }).catch(() => false)) {
            await tab0.click();
            await waitForAngular(page);
        }
        
        const sexoCount = await waitForSelectOptions(page, 'sexo');
        expect(sexoCount).toBeGreaterThan(0);
        console.log(`✓ Sexo: ${sexoCount}`);
        await page.keyboard.press('Escape');
        await page.waitForTimeout(500);
        
        const generoCount = await waitForSelectOptions(page, 'genero');
        expect(generoCount).toBeGreaterThan(0);
        console.log(`✓ Género: ${generoCount}`);
    });

    test('Editar registro - Pre-carga de valores', async ({ page }) => {
        await page.goto(PERSONA_CONSULTAR_URL);
        await page.waitForLoadState('networkidle');
        await waitForAngular(page);
        
        const editButton = page.locator('button:has-text("Editar"), md-button:has(md-icon:has-text("edit"))').first();
        
        if (await editButton.isVisible({ timeout: 10000 }).catch(() => false)) {
            await editButton.click();
            await page.waitForLoadState('networkidle');
            await page.waitForSelector('.loading-overlay', { state: 'hidden', timeout: TIMEOUTS.overlay }).catch(() => {});
            await waitForAngular(page);
            
            const paisSelect = page.locator('md-select[name="pais"]');
            await expect(paisSelect).toBeVisible({ timeout: TIMEOUTS.selector });
            
            const paisText = await paisSelect.locator('md-select-value').textContent();
            console.log(`✓ País pre-cargado: ${paisText}`);
        } else {
            console.log('⚠ No hay registros para editar');
        }
    });

    test('Navegación entre tabs sin errores', async ({ page }) => {
        await page.goto(PERSONA_REGISTRAR_URL);
        await page.waitForLoadState('networkidle');
        await page.waitForSelector('.loading-overlay', { state: 'hidden', timeout: TIMEOUTS.overlay }).catch(() => {});
        
        const tabs = ['Información Básica', 'Características', 'Dirección', 'Representante'];
        
        for (const tabName of tabs) {
            const tab = page.locator(`md-tab-item:has-text("${tabName}")`);
            if (await tab.isVisible({ timeout: 3000 }).catch(() => false)) {
                await tab.click();
                await page.waitForTimeout(1000);
                console.log(`✓ Tab "${tabName}" accesible`);
            }
        }
    });
});
