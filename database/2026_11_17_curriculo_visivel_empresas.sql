-- ============================================================
-- Empreende Vitoria - curriculo visivel para empresas
-- Rodar no phpMyAdmin (producao nao tem SSH/artisan).
--
-- CONFERIR ANTES (se devolver uma linha, nao rode nada):
--   SHOW COLUMNS FROM job_seekers LIKE 'visible_to_companies';
--
-- FACA BACKUP. ALTER TABLE faz commit implicito no MySQL: o
-- START TRANSACTION abaixo segue o padrao dos outros scripts,
-- mas NAO ha rollback para DDL -- o caminho de volta e o dump.
--
-- POR QUE: o Portal da Empresa ganha um banco de talentos
-- (/portal/empresa/talentos) que mostra curriculo e contato.
-- So aparece quem ligar a opcao no proprio portal do usuario;
-- o padrao 0 garante que ninguem fique exposto sem escolher,
-- inclusive os curriculos de balcao feitos pela equipe.
--
-- ORDEM: rodar ANTES de subir os arquivos -- o codigo novo
-- consulta esta coluna e daria 500 sem ela.
--
-- Equivale a migration
-- 2026_11_17_000001_add_visible_to_companies_to_job_seekers_table,
-- que serve ao ambiente local.
-- ============================================================
START TRANSACTION;

ALTER TABLE job_seekers
  ADD COLUMN visible_to_companies TINYINT(1) NOT NULL DEFAULT 0 AFTER status;

COMMIT;

-- Conferencia depois (todas as linhas devem vir com 0):
--   SHOW COLUMNS FROM job_seekers LIKE 'visible_to_companies';
--   SELECT visible_to_companies, COUNT(*) FROM job_seekers GROUP BY visible_to_companies;
