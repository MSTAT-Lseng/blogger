<?php
/**
 * editorExtraFrame：BBCode 编辑器扩展(可视化操作模块)。
 * 传入参数 a：输入框本体的ID。
 * 传入参数 b：不想显示的功能，类型为 array。
 */
class editorExtraFrame
{
    var $no_display;
    var $editor_input;
    function __construct($a, $b = ["all_display" => "true"])
    {
        $this->editor_input = $a;
        $this->no_display = $b;
    }
    // create：构建函数，请勿为 a 赋值。
    public function create($a = '')
    {
        $a = "<div>\n";
        if (!isset($this->no_display['bold'])) {
            $a .= '<a class="editor_bbcode editor_bold" href="javascript:editorInsert(\'bold\', \'' . $this->editor_input . '\');" title="粗体">粗体</a>
';
        }
        if (!isset($this->no_display['italic'])) {
            $a .= '<a class="editor_bbcode editor_italic" href="javascript:editorInsert(\'italic\', \'' . $this->editor_input . '\');" title="斜体">斜体</a>
';
        }
        if (!isset($this->no_display['underline'])) {
            $a .= '<a class="editor_bbcode editor_underline" href="javascript:editorInsert(\'underline\', \'' . $this->editor_input . '\');" title="下划线">下划线</a>
';
        }
        if (!isset($this->no_display['strikethrough'])) {
            $a .= '<a class="editor_bbcode editor_strikethrough" href="javascript:editorInsert(\'strikethrough\', \'' . $this->editor_input . '\');" title="删除线">删除线</a>
';
        }
        $a .= "<span class=\"editor_hr_bbcode\"></span>\n";
        if (!isset($this->no_display['picture'])) {
            $a .= '<a class="editor_bbcode editor_picture" href="javascript:editorAlertInsert(\'picture\', \'' . $this->editor_input . '\');" title="图片">图片</a>
';
        }
        if (!isset($this->no_display['link'])) {
            $a .= '<a class="editor_bbcode editor_link" href="javascript:editorAlertInsert(\'link\', \'' . $this->editor_input . '\');" title="超链接">超链接</a>
';
        }
        if (!isset($this->no_display['emoji'])) {
            $a .= '<a class="editor_bbcode editor_emoji" href="javascript:editorEmojiInsert(\'' . $this->editor_input . '\', \'.editor_emoji\');" title="表情">表情</a>
';
        }
        $a .= "<span class=\"editor_hr_bbcode\"></span>\n";
        if (!isset($this->no_display['fontsize'])) {
            $a .= '<a class="editor_bbcode editor_fontsize" href="javascript:editorExtraInsert(\'fontsize\', \'' . $this->editor_input . '\', \'.editor_fontsize\');" title="字体大小">字体大小</a>
';
        }
        if (!isset($this->no_display['mask'])) {
            $a .= '<a class="editor_bbcode editor_mask" href="javascript:editorInsert(\'mask\', \'' . $this->editor_input . '\');" title="马赛克">马赛克</a>
';
        }
        if (!isset($this->no_display['quote'])) {
            $a .= '<a class="editor_bbcode editor_quote" href="javascript:editorInsert(\'quote\', \'' . $this->editor_input . '\');" title="引用">引用</a>
';
        }
        if (!isset($this->no_display['pre'])) {
            $a .= '<a class="editor_bbcode editor_code" href="javascript:editorInsert(\'pre\', \'' . $this->editor_input . '\');" title="纯文本">纯文本</a>
';
        }
        $a .= "<span class=\"editor_hr_bbcode\"></span>\n";
        if (!isset($this->no_display['music'])) {
            $a .= '<a class="editor_bbcode editor_music" href="javascript:editorMusicInsert(\'' . $this->editor_input . '\', $(\'.editor_music\'));" title="音乐">音乐</a>
';
        }
        if (!isset($this->no_display['video'])) {
            $a .= '<a class="editor_bbcode editor_video" href="javascript:editorVideoInsert(\'' . $this->editor_input . '\', $(\'.editor_video\'));" title="视频">视频</a>
';
        }
        $a .= "</div>\n";
        return $a;
    }
}
