<?php

require_once __DIR__ . '/SDK/config/Common.php';

use OSS\OssClient;
use OSS\Core\OssUtil;
use OSS\Core\OssException;

/**
 * Upload files using multipart upload
 *
 * @return null
 */
function multiuploadFile($uploadFile, $object, $options = []) {
    $bucket = Common::getBucketName();
    $ossClient = Common::getOssClient();
    if (is_null($ossClient)) {
        echo "create oss client error" . PHP_EOL;
        exit;
    }

    try {
        $ossClient->multiuploadFile($bucket, $object, $uploadFile, $options);
    } catch (OssException $e) {
        printf(__FUNCTION__ . ": $uploadFile FAILED\n");
        printf($e->getMessage() . "\n");
        return false;
    }
    return true;
}

/**
 * Use basic multipart upload for file upload.
 *
 * @throws OssException
 */
function putObjectByRawApis($uploadFile) {
    $bucket = Common::getBucketName();
    $ossClient = Common::getOssClient();
    if (is_null($ossClient)) {
        echo "create oss client error" . PHP_EOL;
        exit;
    }
    $object = $uploadFile;
    /**
     *  step 1. Initialize a block upload event, that is, a multipart upload process to get an upload id
     */
    try {
        $uploadId = $ossClient->initiateMultipartUpload($bucket, $object);
    } catch (OssException $e) {
        printf(__FUNCTION__ . ": initiateMultipartUpload FAILED\n");
        printf($e->getMessage() . "\n");
        return;
    }
    print(__FUNCTION__ . ": initiateMultipartUpload OK" . "\n");
    /*
     * step 2. Upload parts
     */
    $partSize = 10 * 1024 * 1024;
    $uploadFileSize = filesize($uploadFile);
    $pieces = $ossClient->generateMultiuploadParts($uploadFileSize, $partSize);
    $responseUploadPart = array();
    $uploadPosition = 0;
    $isCheckMd5 = true;
    foreach ($pieces as $i => $piece) {
        $fromPos = $uploadPosition + (integer) $piece[$ossClient::OSS_SEEK_TO];
        $toPos = (integer) $piece[$ossClient::OSS_LENGTH] + $fromPos - 1;
        $upOptions = array(
            $ossClient::OSS_FILE_UPLOAD => $uploadFile,
            $ossClient::OSS_PART_NUM => ($i + 1),
            $ossClient::OSS_SEEK_TO => $fromPos,
            $ossClient::OSS_LENGTH => $toPos - $fromPos + 1,
            $ossClient::OSS_CHECK_MD5 => $isCheckMd5,
        );
        if ($isCheckMd5) {
            $contentMd5 = OssUtil::getMd5SumForFile($uploadFile, $fromPos, $toPos);
            $upOptions[$ossClient::OSS_CONTENT_MD5] = $contentMd5;
        }
        //2. Upload each part to OSS
        try {
            $responseUploadPart[] = $ossClient->uploadPart($bucket, $object, $uploadId, $upOptions);
        } catch (OssException $e) {
            printf(__FUNCTION__ . ": initiateMultipartUpload, uploadPart - part#{$i} FAILED\n");
            printf($e->getMessage() . "\n");
            return;
        }
        printf(__FUNCTION__ . ": initiateMultipartUpload, uploadPart - part#{$i} OK\n");
    }
    $uploadParts = array();
    foreach ($responseUploadPart as $i => $eTag) {
        $uploadParts[] = array(
            'PartNumber' => ($i + 1),
            'ETag' => $eTag,
        );
    }
    /**
     * step 3. Complete the upload
     */
    try {
        $ossClient->completeMultipartUpload($bucket, $object, $uploadId, $uploadParts);
    } catch (OssException $e) {
        printf(__FUNCTION__ . ": completeMultipartUpload FAILED\n");
        printf($e->getMessage() . "\n");
        return;
    }
    printf(__FUNCTION__ . ": completeMultipartUpload OK\n");
}

/**
 * Upload by directories
 *
 *
 */
function uploadDir($localDirectory, $prefix) {
    $bucket = Common::getBucketName();
    $ossClient = Common::getOssClient();
    if (is_null($ossClient)) {
        echo "create oss client error" . PHP_EOL;
        exit;
    }
    try {
        $ossClient->uploadDir($bucket, $prefix, $localDirectory);
    } catch (OssException $e) {
        printf(__FUNCTION__ . ": FAILED\n");
        printf($e->getMessage() . "\n");
        return;
    }
    printf(__FUNCTION__ . ": completeMultipartUpload OK\n");
}

/**
 * Get ongoing multipart uploads
 *
 */
function listMultipartUploads() {
    $bucket = Common::getBucketName();
    $ossClient = Common::getOssClient();
    if (is_null($ossClient)) {
        echo "create oss client error" . PHP_EOL;
        exit;
    }
    $options = array(
        'max-uploads' => 100,
        'key-marker' => '',
        'prefix' => '',
        'upload-id-marker' => ''
    );
    try {
        $listMultipartUploadInfo = $ossClient->listMultipartUploads($bucket, $options);
    } catch (OssException $e) {
        printf(__FUNCTION__ . ": listMultipartUploads FAILED\n");
        printf($e->getMessage() . "\n");
        return false;
    }
    $listUploadInfo = $listMultipartUploadInfo->getUploads();
    return $listUploadInfo;
}

function listFiles($prefix) {
    $bucket = Common::getBucketName();
    $ossClient = Common::getOssClient();
    if (is_null($ossClient)) {
        echo "create oss client error" . PHP_EOL;
        exit;
    }

    $delimiter = '/';
    $nextMarker = '';
    $maxkeys = 30;
    $files = [];
    while (true) {
        $options = array(
            'delimiter' => $delimiter,
            'prefix' => $prefix,
            'max-keys' => $maxkeys,
            'marker' => $nextMarker,
        );
        try {
            $listObjectInfo = $ossClient->listObjects($bucket, $options);
        } catch (OssException $e) {
            printf(__FUNCTION__ . ": FAILED\n");
            printf($e->getMessage() . "\n");
            return false;
        }
        // 得到nextMarker，从上一次listObjects读到的最后一个文件的下一个文件开始继续获取文件列表
        $nextMarker = $listObjectInfo->getNextMarker();
        $listObject = $listObjectInfo->getObjectList();
        $listPrefix = $listObjectInfo->getPrefixList();
        for ($i = 0; $i < count($listObject); $i++){
            $files[$listObject[$i]->getKey()] = $listObject[$i]->getSize();
        }
        if ($nextMarker === '') {
            break;
        }
    }
    return $files;
}
