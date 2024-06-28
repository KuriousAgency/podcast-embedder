<?php
/**
 * Podcast Embedder plugin for Craft CMS 3.x
 *
 * Podcast fieldtype
 *
 * @link      https://kurious.agency
 * @copyright Copyright (c) 2019 Kurious Agency
 */

namespace kuriousagency\podcastembedder;

use kuriousagency\podcastembedder\services\PodcastEmbedderService;
use kuriousagency\podcastembedder\variables\PodcastEmbedderVariable;
use kuriousagency\podcastembedder\fields\Podcast as PodcastField;

use Craft;
use craft\base\Plugin;
use craft\services\Plugins;
use craft\events\PluginEvent;
use craft\web\UrlManager;
use craft\services\Fields;
use craft\web\twig\variables\CraftVariable;
use craft\events\RegisterComponentTypesEvent;
use craft\events\RegisterUrlRulesEvent;

use yii\base\Event;

/**
 * Class PodcastEmbedder
 *
 * @author    Kurious Agency
 * @package   PodcastEmbedder
 * @since     0.0.1
 *
 */
class PodcastEmbedder extends Plugin
{
    // Static Properties
    // =========================================================================

    /**
     * @var PodcastEmbedder
     */
    public static $plugin;

    // Public Properties
    // =========================================================================
    public string $schemaVersion = '0.0.1';

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();
		self::$plugin = $this;

		$this->setComponents([
            'service' => PodcastEmbedderService::class,
		]);

        /*Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_SITE_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['siteActionTrigger1'] = 'podcast-embedder/podcast';
            }
        );*/

        /*Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_CP_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['cpActionTrigger1'] = 'podcast-embedder/podcast/do-something';
            }
        );*/

        Event::on(
            Fields::class,
            Fields::EVENT_REGISTER_FIELD_TYPES,
            static function (RegisterComponentTypesEvent $event) : void {
                $event->types[] = PodcastField::class;
            }
        );

        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            static function (Event $event) : void {
                /** @var CraftVariable $variable */
                $variable = $event->sender;
                $variable->set('podcastEmbedder', PodcastEmbedderVariable::class);
            }
        );

        Event::on(
            Plugins::class,
            Plugins::EVENT_AFTER_INSTALL_PLUGIN,
            static function (PluginEvent $event) : void {
            }
        );

        Craft::info(
            Craft::t(
                'podcast-embedder',
                '{name} plugin loaded',
                ['name' => $this->name]
            ),
            __METHOD__
        );
    }

    // Protected Methods
    // =========================================================================

}
