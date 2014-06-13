<?php

class ImageFileSeeder extends Seeder
{
    protected $blocksize = 6144;


    public function run()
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

        // Download each file from the remote URL and place locally in the public folder
        $failed = 0;
        $messages = array();
        $list = PictureInfo::with('property')->get();
        $count = $list->count();
        $i = 0;

        foreach ($list as $pic) {

            $i++;
            $url = $pic->strURL;
            $filename = substr($url, strrpos($url, '/') + 1);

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

            // Make the local file path and url
            $pathParts = array(
                'images',
                'villas',
                $pic->property->strPropId,
                $filename,
            );
            $filepath = public_path(implode(DIRECTORY_SEPARATOR, $pathParts));
            $newUrl = '/' . implode('/', $pathParts);

            // If the file already exists, make sure the picture is pointing at the correct URL, skip downloading
            if (File::exists($filepath)) {
                if ($pic->strURL != $newUrl) {
                    $pic->strURL = $newUrl;
                    $pic->save();
                }
                continue;
            }

            // Download the save the file
            try {
                echo "Downloading [$i/$count] $url\n";
                $contents = file_get_contents($url);
                File::put($filepath, $contents);
            } catch (ErrorException $ex) {
                //$pic->delete();
                $failed++;
                $messages[] = $ex->getMessage();
                continue;
            }

            // Update the PictureInfo resource to point to the local URL
            $pic->strURL = $newUrl;
            $pic->save();
        }

        if ($failed) {
            echo "Failed to download [$failed] images.\n";
            echo implode("\n", $messages) . "\n";
        }

        $bad = PictureInfo::whereNotNull('deleted_at')->count();
        echo "There are [$bad] unresolved images.\n";
    }
}
