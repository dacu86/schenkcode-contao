-- Testdaten: eine Website mit Shop-Seite und Knopf-Seite (Shop „versamedia“ auf der echten schenkcode.de).
SET NAMES utf8mb4;
DELETE FROM tl_content WHERE type = 'schenkcode'; DELETE FROM tl_article; DELETE FROM tl_page; DELETE FROM tl_layout; DELETE FROM tl_theme;
INSERT INTO tl_theme (id, tstamp, name, author) VALUES (1, UNIX_TIMESTAMP(), 'Test', 'Test');
INSERT INTO tl_layout (id, pid, tstamp, name, `rows`, cols, modules, template, type) VALUES (1, 1, UNIX_TIMESTAMP(), 'Standard', '1rw', '1cl', 'a:1:{i:0;a:3:{s:3:"mod";s:1:"0";s:3:"col";s:4:"main";s:6:"enable";s:1:"1";}}', 'fe_page', 'default');
INSERT INTO tl_page (id, pid, sorting, tstamp, title, alias, type, language, fallback, includeLayout, layout, published, dns, useSSL) VALUES
 (1, 0, 128, UNIX_TIMESTAMP(), 'Café Test', 'cafe-test', 'root', 'de', 1, 1, 1, 1, '', 0),
 (2, 1, 128, UNIX_TIMESTAMP(), 'Gutscheine', 'index', 'regular', '', 0, 0, 0, 1, '', 0),
 (3, 1, 256, UNIX_TIMESTAMP(), 'Knopf', 'knopf', 'regular', '', 0, 0, 0, 1, '', 0);
INSERT INTO tl_article (id, pid, sorting, tstamp, title, alias, inColumn, published) VALUES (1, 2, 128, UNIX_TIMESTAMP(), 'Gutscheine', 'gutscheine', 'main', 1), (2, 3, 128, UNIX_TIMESTAMP(), 'Knopf', 'knopf-artikel', 'main', 1);
INSERT INTO tl_content (pid, ptable, sorting, tstamp, type, headline, schenkcodeShop, schenkcodeDisplay, schenkcodeText, schenkcodeColor) VALUES
 (1, 'tl_article', 128, UNIX_TIMESTAMP(), 'schenkcode', 'a:2:{s:4:"unit";s:2:"h2";s:5:"value";s:10:"Gutscheine";}', 'versamedia', 'shop', '', ''),
 (2, 'tl_article', 128, UNIX_TIMESTAMP(), 'schenkcode', '', 'versamedia', 'button', 'Jetzt Gutschein schenken', '1F6F5C');
