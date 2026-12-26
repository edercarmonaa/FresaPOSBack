from pathlib import Path
import sys
import zipfile

required = {'artisan', 'public/index.php', 'public/css/ui/tailwind.css',
            'public/js/ui/layout.js', 'vendor/autoload.php', 'deploy/azure/start.sh',
            'deploy/azure/gd.sh', 'deploy/azure/open.sh', 'deploy/azure/check.php', 'deploy/azure/nginx.conf',
            'RELEASE', 'VERSION', 'composer.lock', 'bootstrap/app.php', 'modules_statuses.json',
            'config/azure.php', 'app/Http/SchedulerTick.php'}


def allowed(path):
    parts = set(path.as_posix().lower().split('/'))
    if path.as_posix().startswith('bootstrap/cache/') and path.name not in {
            'modules.php', 'packages.php', 'services.php', '.gitignore'}:
        raise ValueError(path)
    if path.is_symlink() or parts & {'.git', 'node_modules', '.aws', '.ssh'}:
        raise ValueError(path)
    if path.name.lower().startswith('.env') or path.name.lower() in {'auth.json', 'id_rsa'} or (
            path.suffix.lower() in {'.sql', '.bak', '.mdf', '.ldf', '.pem', '.key', '.pfx', '.dump'}):
        raise ValueError(path)
    return not parts.intersection({'tests', 'test', 'docs', '.github'}) and path.parts[0] != 'storage'


def build(target):
    with zipfile.ZipFile(target, 'x', zipfile.ZIP_DEFLATED) as archive:
        for path in sorted(Path('.').rglob('*')):
            if allowed(path) and path.is_file():
                archive.write(path)
    with zipfile.ZipFile(target) as archive:
        if archive.testzip() or required.difference(archive.namelist()):
            raise ValueError('Artefacto incompleto o corrupto')


if __name__ == '__main__':
    build(sys.argv[1])
