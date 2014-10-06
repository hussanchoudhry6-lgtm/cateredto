<?php

class ImageFileSeeder extends Seeder
{
    protected $blocksize = 6144;


    public function run()
    {
        $this->ensureMainDir();
        $this->processPictures();
    }

    public function ensureMainDir()
    {
        // Crate the directory to store the files
        $dirParts = array(
            'images',
            'villas',
        );
        $dir = public_path(implode(DIRECTORY_SEPARATOR, $dirParts));
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir);
        }
    }

    protected function processPictures()
    {
        // Download each file from the remote URL and place locally in the public folder
        $failed = 0;
        $messages = array();
        $list = PictureInfo::with('property')->get();
        $count = $list->count();
        $i = 0;

        foreach ($list as $pic) {
            $i++;
            // echo "Processing picture [$i/$count]\n";
            try {
                $this->ensureVillaDirectory($pic);
                $this->processPic($pic);
            }
            catch (ErrorException $ex) {
                $failed++;
                $messages[] = $ex->getMessage();
                continue;
            }
        }

        if ($failed) {
            echo implode("\n", $messages) . "\n";
            echo "Failed to download [$failed] images.\n";
        }

        $bad = PictureInfo::whereNull('thumbURL')->count();
        if ($bad) {
            echo "There are [$bad] unresolved images.\n";
        }
    }

    protected function ensureVillaDirectory(PictureInfo $pic)
    {
        // Crate the directory to store the files
        $dirParts = array(
            'images',
            'villas',
            $pic->property->strPropId,
        );
        $dir = public_path(implode(DIRECTORY_SEPARATOR, $dirParts));
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir);
        }
    }

    protected function processPic(PictureInfo $pic)
    {
        // Get the filename from the current url
        $url = $pic->strURL;
        $strpos = strrpos($url, '/');

        $thumbFilename = substr($url, $strpos + 1);
        $largeFilename = 'L' . $thumbFilename;

        $thumbUrl = $url;
        $largeUrl = substr($url, 0, $strpos) . '/L' . $thumbFilename;

        $pic->thumbURL = $this->downloadFile($pic, $thumbFilename, $thumbUrl);
        if ($pic->blnHasLargeImage) {
            $pic->largeURL = $this->downloadFile($pic, $largeFilename, $largeUrl);
        } else {
            $pic->largeURL = $pic->thumbURL;
        }

        $pic->save();
    }

    protected function downloadFile(PictureInfo $pic, $filename, $url)
    {
        $pathParts = array(
            'images',
            'villas',
            $pic->property->strPropId,
            $filename
        );

        $newUrl   = '/' . implode('/', $pathParts);
        $filepath = public_path(implode(DIRECTORY_SEPARATOR, $pathParts));

        // If the file already exists, make sure the picture is pointing at the correct URL, skip downloading
        $exists = File::exists($filepath);
        $hashMatches = $this->checkHash($pic, $filepath);

        if (!$exists || !$hashMatches) {

            if (!$exists)            echo "Doesn't exist: $filepath\n";
            else if (!$hashMatches)  echo "Hash fails: $filepath\n";

            // Download and save the file
            echo "Downloading: $url\n";
            $contents = file_get_contents($url);
            if (!$contents) {
                throw new ErrorException('Invalid image URL [$url]');
            }

            File::put($filepath, $contents);
            File::put($filepath . '.hash', $pic->strImageHash);
        }

        return $newUrl;
    }

    protected function checkHash(PictureInfo $pic, $filepath)
    {
        $hashfile = $filepath . '.hash';
        if (!File::exists($hashfile)) {
            return false;
        }

        return $pic->strImageHash == file_get_contents($hashfile);
    }
}
