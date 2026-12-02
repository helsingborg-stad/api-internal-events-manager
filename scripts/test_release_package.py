import subprocess
import tempfile
import unittest
import zipfile
from pathlib import Path

import release_package


class ReleasePackageTest(unittest.TestCase):
    def setUp(self):
        self.temp = tempfile.TemporaryDirectory()
        self.root = Path(self.temp.name)
        subprocess.run(["git", "init", "-q", str(self.root)], check=True)
        self.files = {name: b"content" for name in release_package.REQUIRED}
        for name, content in self.files.items():
            path = self.root / name
            path.parent.mkdir(parents=True, exist_ok=True)
            path.write_bytes(content)
        subprocess.run(["git", "-C", str(self.root), "add", "."], check=True)
        self.archive = self.root / "archive.zip"

    def tearDown(self):
        self.temp.cleanup()

    def test_create_contains_runtime_only(self):
        for name in ("source/php/ExampleTest.php", "source/php/Example.test.php", "scripts/seed-test-data.php", "phpunit.xml"):
            path = self.root / name
            path.parent.mkdir(parents=True, exist_ok=True)
            path.write_text("dev")
        subprocess.run(["git", "-C", str(self.root), "add", "."], check=True)
        release_package.create(self.root, self.archive)
        with zipfile.ZipFile(self.archive) as package:
            names = package.namelist()
        self.assertEqual(sorted(names), sorted(release_package.REQUIRED))

    def test_untracked_files_are_not_packaged(self):
        (self.root / "source/php/Untracked.php").write_text("untracked")
        release_package.create(self.root, self.archive)
        with zipfile.ZipFile(self.archive) as package:
            self.assertNotIn("source/php/Untracked.php", package.namelist())

    def test_forbidden_and_traversal_entries_fail(self):
        for name in ("vendor/autoload.php", "source/php/../secret", "source/php/.env"):
            with self.subTest(name=name):
                release_package.create(self.root, self.archive)
                with zipfile.ZipFile(self.archive, "a") as package:
                    package.writestr(name, "bad")
                with self.assertRaisesRegex(ValueError, "forbidden"):
                    release_package.validate(self.archive)

    def test_symlink_input_fails(self):
        (self.root / "source/php/Link.php").symlink_to(self.root / "source/php/App.php")
        subprocess.run(["git", "-C", str(self.root), "add", "source/php/Link.php"], check=True)
        with self.assertRaisesRegex(ValueError, "Unsafe"):
            release_package.create(self.root, self.archive)

    def test_missing_runtime_file_fails(self):
        (self.root / "source/php/App.php").unlink()
        with self.assertRaisesRegex(ValueError, "missing input"):
            release_package.create(self.root, self.archive)


if __name__ == "__main__":
    unittest.main()
