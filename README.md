# GDPR Dump

GDPR-dump is a tool that can be used to obfuscate PII from database dumps.

See https://aligent.atlassian.net/wiki/x/V4B81w for more information about the configuration of this tool 

## How to set up
Some files need to be added into Magento environment - the binary gdpr-dump file, configuration files and a php script used to pull database creds from the Adobe Commerce environment. 

### Quick and dirty but still effective way, on an Adobe Commerce Cloud environment

1. Clone the gdpr repository to a temporary location on your local

        git clone git@bitbucket.org:aligent/gdpr-dump.git gdpr
        cd gdpr

2. Upload the files to the live environment (note the `var` not `bin` is chosen only because it's writable.). F

        scp gdpr.php <ssh-endpoint_of_your_live_environment>:app/etc
        [ONLY WHEN NEEDED] scp custom_tables.yml <ssh-endpoint_of_your_live_environment>:app/etc
        scp gdpr-dump.phar <ssh-endpoint_of_your_live_environment>:var


3. SSH to the environment and run `php app/etc/gdpr.php` to build `./app/etc/gdpr_config.yml`. You might want to update `php app/etc/gdpr.php` to include `custom_tables.yml` or update stripped table list (uses n98's "@stripped" by default) if needed. See the next section for the details. 

4. Run the binary to dump the objuscated database

        var/gdpr-dump.phar ./app/etc/gdpr_config.yml  > var/gdpr_dump.sql


### More robust and permenant implementation inside project's codebase 

1. Clone the gdpr repository

        git clone git@bitbucket.org:aligent/gdpr-dump.git gdpr
        cd gdpr
        
2. If required, add configruation for custom tables into `custom_tables.yml` and uncomment in `gdpr.php` script
        
        nano gdpr.php
    
    See the following example:

        ...
        $data = [
            'extends' => [
                // 'custom_tables.yml', /// uncomment if configuration for custom_tables.yml is filled 
                'magento2'
            ],
        ...

3. Move `gdpr-dump.phar` to `bin`

        mv gdpr-dump.phar ../bin

4. Move `custom_tables.yml` and `gdpr.php` to `etc`

        mv custom_tables.yml gdpr.php ../app/etc

5. Remove gdpr directory from your local

        cd ..
        rm -rf gdpr

6. Push changes to Adobe Commerce codebase


## Obfuscation of custom tables
The configuration to obfuscate default tables for a Magento Databse are in default_magento2.yml. Any obfuscation configuration for custom tables specific to the codebase needs to be added into the custom.yml file, following https://github.com/Smile-SA/gdpr-dump/wiki/Configuration-File#data-converters
