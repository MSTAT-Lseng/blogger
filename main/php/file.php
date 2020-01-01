<?php
/**
 * uploadImage：上传图片
 * 参数a：$_FILES类型的文件体传参，参数 b：相对根目录路径
 */
class uploadImage
{
    var $fileObj;
    var $allowedExts = array("gif", "jpeg", "jpg", "png");
    // 允许上传的图片后缀
    var $temp;
    var $extension;
    var $filename_random;
    var $rootpath;
    var $fileType;
    var $outFilePath;
    function __construct($a, $b)
    {
        $this->fileObj = $a;
        $this->rootpath = $b;
    }
    // isRealImage：判断图片是否是真的图片
    // 参数 a：图片路径
    // 请勿为 b，c 赋值
    public function isRealImage($a, $b = '', $c = '')
    {
        $this->fileType = ".gif|.jpeg|.png|.bmp";
        if (file_exists($a)) {
            $b = getimagesize($a);
            $c = image_type_to_extension($b['2']);
            return stripos($this->fileType, $c);
        } else {
            return false;
        }
    }
    // create：上传函数。返回 false 或文件名称
    public function create()
    {
        $this->filename_random = mt_rand();
        $this->temp = explode(".", $this->fileObj["name"]);
        $this->extension = end($this->temp);
        if (($this->fileObj["type"] == "image/gif" || $this->fileObj["type"] == "image/jpeg" || $this->fileObj["type"] == "image/jpg" || $this->fileObj["type"] == "image/pjpeg" || $this->fileObj["type"] == "image/x-png" || $this->fileObj["type"] == "image/png") && $this->fileObj["size"] < 1572864 && in_array($this->extension, $this->allowedExts)) {
            if ($this->fileObj['error'] > 0) {
                return false;
            } else {
                if (file_exists($this->rootpath . 'data/image/' . $this->filename_random . '.' . $this->extension)) {
                    return false;
                } else {
                    $this->outFilePath = $this->rootpath . 'data/image/' . $this->filename_random . '.' . $this->extension;
                    move_uploaded_file($this->fileObj["tmp_name"], $this->outFilePath);
                    if ($this->isRealImage($this->outFilePath)) {
                        return $this->filename_random . '.' . $this->extension;
                    } else {
                        unlink($this->outFilePath);
                        return false;
                    }
                }
            }
        } else {
            return false;
        }
    }
}
