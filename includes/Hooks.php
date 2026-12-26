<?php
namespace Isekai\MindMap;

use MediaWiki\Hook\EditPage__showEditForm_initialHook;
use MediaWiki\Hook\ParserFirstCallInitHook;
use MediaWiki\Title\Title;

class Hooks implements EditPage__showEditForm_initialHook, ParserFirstCallInitHook {
    public static function registrationCallback() {
		require_once dirname(__DIR__) . '/defines.php';
    }

    /**
	 * 设置默认的内容模型
	 * @param \MediaWiki\Title\Title $title the Title in question
	 * @param string &$model The model name
	 * @return bool
	 */
	public static function onContentHandlerDefaultModelFor(Title $title, &$model) {
		if ($title->getNamespace() === NS_MINDMAP) {
			$model = CONTENT_MODEL_ISEKAI_MINDMAP;
			return false;
		}
		return true;
	}

	/**
	 * 显示思维导图编辑器
	 * @param \MediaWiki\EditPage\EditPage $editpage
	 * @param \MediaWiki\Output\OutputPage $output
	 * @return void
	 * @throws \ErrorPageError
	 */
	public function onEditPage__showEditForm_initial( $editpage, $output ) {
		$title = $editpage->getContextTitle();
		$model = $editpage->contentModel;
		$format = $editpage->contentFormat;

		if ($model === CONTENT_MODEL_ISEKAI_MINDMAP) {
			$output->addModules('ext.isekaiMindMap.editor');
		}
	}

	/**
     * @param \MediaWiki\Parser\Parser $parser
     * @return bool
     * @throws \MWException
     */
    public function onParserFirstCallInit( $parser ) {
		$parser->setHook('isekaimindmap', [MindMapTag::class, 'render']);
		return true;
	}
}
