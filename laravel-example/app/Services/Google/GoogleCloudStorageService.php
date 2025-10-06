<?php

namespace App\Services\Google;

use Google\Cloud\Storage\StorageClient;
use Illuminate\Support\Facades\Log;

class GoogleCloudStorageService
{
    protected $bucket;

    /**
     * GoogleCloudStorageService constructor.
     *
     * Initializes the Google Cloud Storage client and sets the bucket.
     * The project ID and bucket name are retrieved from the configuration.
     * If a key file is specified, it is used for authentication.
     */
    public function __construct()
    {
        $config = [
            'projectId' => config('services.google.project_id'),
        ];

        if (config('services.google.key_file')) {
            $config['keyFilePath'] = config('services.google.key_file');
        }

        $storage = new StorageClient($config);
        $this->bucket = $storage->bucket(config('services.google.bucket.name'));
    }

    /**
     * Uploads a file to Google Cloud Storage.
     * 
     * @param string $file The path to the file to upload.
     * @param string $destinationPath The path in the bucket where the file will be stored.
     * @return string The name of the uploaded object in the bucket.
     */
    public function upload($file, $destinationPath): string
    {
        $object = $this->bucket->upload(
            file_get_contents($file),
            ['name' => $destinationPath]
        );

        return $object->name();
    }

    /**
     * Uploads a file stream to Google Cloud Storage.
     * 
     * @param resource $stream The file stream to upload.
     * @param string $destinationPath The path in the bucket where the file will be stored.
     * @param string $mimeType The MIME type of the file. Default is 'application/zip'.
     * @return string The name of the uploaded object in the bucket.
     */
    public function uploadStream($stream, string $destinationPath, string $mimeType = 'application/zip'): string
    {
        $object = $this->bucket->upload(
            $stream,
            [
                'name' => $destinationPath,
                'metadata' => [
                    'contentType' => $mimeType,
                ],
            ]
        );

        return $object->name();
    }

    /**
     * Generates a signed URL for uploading a file to Google Cloud Storage.
     * 
     * @param string $filename The name of the file to be uploaded.
     * @param string $mimeType The MIME type of the file to be uploaded.
     * @return string The signed upload URL.
     */
    public function getSignedUploadUrl(string $filename, string $mimeType): string
    {
        $object = $this->bucket->object($filename);

        $url = $object->signedUrl(
            now()->addMinutes(15),
            [
                'method' => 'PUT',
                'contentType' => $mimeType,
            ]
        );

        return  $url;
    }

    /**
     * Deletes a file from Google Cloud Storage.
     * 
     * @param string $path The path of the file to delete in the bucket.
     * @return void
     * 
     * @throws \Exception If the object cannot be deleted for any reason.
     * 
     * @see https://cloud.google.com/storage/docs/json_api/v1/objects/delete
     * @see https://cloud.google.com/storage/docs/deleting-objects
     * @see https://cloud.google.com/storage/docs/permissions
     * @see https://cloud.google.com/storage/docs/handling-errors
     * 
     * @example
     * $storageService = new GoogleCloudStorageService();
     * $storageService->delete('path/to/file.txt');
     * 
     * This method deletes a file from Google Cloud Storage. It uses the Google Cloud Storage PHP client library to perform the deletion.
     * The method will throw an exception if the object does not exist, if there are permission issues, or if there is a service error.
     */
    public function delete($path): void
    {
        $object = $this->bucket->object($path);

        if ($object->exists()) {
            $object->delete();
            Log::info("GCS: Deleted $path");
        } else {
            Log::warning("GCS: File not found, cannot delete $path");
        }
    }

    /**
     * Generates a signed URL for a file in Google Cloud Storage.
     * 
     * @param string $path The path of the file in the bucket.
     * @param int $expirationMinutes The number of minutes the signed URL will be valid for. Default is 60 minutes.
     * 
     * @return string The signed URL that can be used to access the file.
     */
    public function generateSignedUrl($path, $expirationMinutes = 360): string
    {
        $object = $this->bucket->object($path);

        return $object->signedUrl(
            now()->addMinutes($expirationMinutes)->getTimestamp(),
            ['version' => 'v4']
        );
    }
}