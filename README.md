# GDPR Dump

GDPR-dump is a tool that can be used to obfuscate PII from database dumps.

See https://aligent.atlassian.net/wiki/x/V4B81w for more information about the configuration of this tool 

## How to set up
This repo should be cloned into a Magento codebase. 

It contains the binary gdpr-dump file, configuration files and a php script used to pull database creds from the Adobe Commerce environment. 

### Inside project's codebase 

1. Clone the gdpr repository

        git clone git@bitbucket.org:aligent/gdpr-dump.git gdpr
        cd gdpr
        
2. Edit Magento2 version variable in `gdpr.php` script, and if required, add configruation for custom tables into `custom_tables.yml` and uncomment in script
        
        nano gdpr.php
    
    See the following example:

        ...
        $data = [
            'extends' => [
                // 'custom_tables.yml', /// uncomment if configuration for custom_tables.yml is filled 
                'magento2'
            ],
            'version' => '2.4.6', 
        ...

3. Move `gdpr-dump.phar` to `bin`

        mv gdpr-dump.phar ../bin

4. Move `custom_tables.yml` and `gdpr.php` to `etc`

        mv custom_tables.yml gdpr.php ../app/etc

5. Remove gdpr directory

        cd ..
        rm -rf gdpr

6. Push changes to codebase


## Obfuscation of custom tables
The configuration to obfuscate default tables for a Magento Databse are in default_magento2.yml. Any obfuscation configuration for custom tables specific to the codebase needs to be added into the custom.yml file, following https://github.com/Smile-SA/gdpr-dump/wiki/Configuration-File#data-converters
