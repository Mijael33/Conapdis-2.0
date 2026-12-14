describe('Wizard Persona', () => {
  const wizardPath = Cypress.env('WIZARD_PATH') || '/personas/nuevo';

  before(() => {
    // Si necesitas autenticación previa, implementa aquí.
  });

  it('carga la página del wizard', () => {
    cy.visit(wizardPath);
    cy.location('pathname').should('contain', wizardPath.replace(/^https?:\/\/.+?\//, '/'));
  });

  it('smoke: puede llenar algunos campos básicos y guardar', () => {
    cy.fixture('persona_basic.json').then((data) => {
      cy.visit(wizardPath);

      // Ejemplos de inputs simples si existen
      if (data.cedula) cy.get('input[name="cedula"], #cedula').first().type(String(data.cedula));
      if (data.nombres) cy.get('input[name="nombres"], #nombres').first().type(data.nombres);
      if (data.apellidos) cy.get('input[name="apellidos"], #apellidos').first().type(data.apellidos);
      if (data.email) cy.get('input[type="email"], input[name="email"], #email').first().type(data.email);

      // Botón guardar genérico (ajusta selector según tu UI)
      cy.contains('button, a', /guardar|save/i).first().click({ force: true });

      // Verifica mensaje de éxito genérico
      cy.contains(/registro actualizado|guardado|éxito|exitosamente/i, { timeout: 10000 });
    });
  });
});
