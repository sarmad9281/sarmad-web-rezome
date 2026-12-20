"""Static checks: fail closed if deployment's file allowlist expands unexpectedly."""
import pathlib
import re
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[2]


class DeploymentAllowlistTest(unittest.TestCase):
    def test_paths_are_explicit_existing_and_unique(self):
        code = (ROOT / 'deploy/deploy.php').read_text()
        match = re.search(r'\$files = \[(.*?)\];', code, re.S)
        self.assertIsNotNone(match)
        files = re.findall(r"'([^']+)'", match.group(1))
        self.assertTrue(files)
        self.assertEqual(len(files), len(set(files)))
        for name in files:
            self.assertRegex(name, r'^(?:index\.php|deploy-status\.php|inc/[a-z0-9_-]+\.php|assets/[a-z0-9_-]+\.(?:js|css|svg))$')
            self.assertTrue((ROOT / name).is_file(), name)
            self.assertNotIn(name, {'inc/db-local.php', 'inc/install.lock'})
        self.assertNotIn('inc/schema.sql', files)

    def test_no_schema_or_host_secrets_tracked(self):
        ignore = (ROOT / '.gitignore').read_text()
        for item in ('/config.php', '/inc/db-local.php', '/inc/install.lock'):
            self.assertIn(item, ignore)

if __name__ == '__main__':
    unittest.main()
