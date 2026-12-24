import sys
import unittest
from pathlib import Path
from tempfile import TemporaryDirectory
from contextlib import chdir
import yaml

sys.path.insert(0, 'deploy/azure')
from archive import allowed, build, required


class Infrastructure(unittest.TestCase):
    def test_production(self):
        settings = dict(line.split('=', 1) for line in Path('.env.production.example').read_text().splitlines())
        for key in ('APP_KEY', 'DB_PASSWORD', 'SCHEDULER_SECRET', 'ORIGIN_SECRET'):
            self.assertEqual(settings[key], '')
        for key, expected in dict(APP_ENV='production', APP_DEBUG='false', DB_ENCRYPT='yes',
                                  DB_TRUST_SERVER_CERTIFICATE='no', SESSION_SECURE_COOKIE='true',
                                  APP_URL='https://fresapos.karedit.com.mx').items():
            self.assertEqual(settings[key], expected)
        root = settings['LARAVEL_STORAGE_PATH']
        self.assertEqual(root, '/home/fresapos/storage')
        nginx = Path('deploy/azure/nginx.conf').read_text()
        self.assertIn(root + '/app/public/', nginx)
        self.assertIn('if (!-f /home/fresapos/enabled)', nginx)
        self.assertIn('fastcgi_param HTTPS on;', nginx)
        self.assertIn('REMOTE_ADDR $http_x_fresa_ip;', nginx)
        self.assertNotIn('forwarded_for', nginx)
        self.assertIn('if ($http_x_fresa_origin !=', nginx)

    def test_workflow(self):
        source = Path('.github/workflows/deploy-azure.yml').read_text()
        flow = yaml.load(source, Loader=yaml.BaseLoader)
        self.assertEqual(list(flow['on']), ['workflow_dispatch'])
        self.assertEqual(flow['jobs']['publish']['environment'], 'production')
        self.assertEqual(flow['jobs']['publish']['permissions']['id-token'], 'write')
        self.assertNotIn('id-token', flow['permissions'])
        self.assertIn('vars.AZURE_APPROVED_TAG', source)
        self.assertIn('git merge-base --is-ancestor', source)
        self.assertIn('sha256sum -c', source)
        self.assertIn('--target-path /home/site/fresa ', source)
        self.assertNotIn('secrets.', source)

    def test_package(self):
        for name in ['.env', '.env.production', 'auth.json', 'public/a.sql', 'bootstrap/cache/config.php', 'a.pem', 'node_modules/a']:
            with self.assertRaises(ValueError):
                allowed(Path(name))
        for name in ['Modules/A/tests/test.php', 'storage/app/private/file']:
            self.assertFalse(allowed(Path(name)))
        with TemporaryDirectory() as tmp, chdir(tmp):
            Path('source').mkdir()
            with chdir('source'):
                with self.assertRaises(ValueError):
                    build('../broken.zip')
                for name in required:
                    Path(name).parent.mkdir(parents=True, exist_ok=True)
                    Path(name).touch()
                build('../ok.zip')


if __name__ == '__main__':
    unittest.main()
