# Contributing to Mage-OS

Contributions to the Mage-OS Magento 2 codebase are done using the fork & pull model.
This contribution model has contributors maintaining their own fork of the Mage-OS Magento 2 repository.
The forked repository is then used to submit a request to the base repository to "pull" a set of changes.
For more information on pull requests please refer to [GitHub Help](https://help.github.com/articles/about-pull-requests/).

Contributions can take the form of new components or features, changes to existing features, tests, documentation (such as developer guides, user guides, examples, or specifications), bug fixes or optimizations.

The Mage-OS Magento 2 development team or community maintainers will review all issues and contributions submitted by the community of developers in the first in, first out order.
During the review we might require clarifications from the contributor.
If there is no response from the contributor within two weeks, the pull request will be closed.

For more detailed information on contribution please read the [Mage-OS contributing guide](https://mage-os.org/community/contributing/).

## Contribution requirements

1. Contributions must adhere to the [Mage-OS coding standards](https://devdocs.mage-os.org/docs/main/magento-2-coding-standards) (compatible with Magento Open Source coding standards).
2. Pull requests (PRs) must be accompanied by a meaningful description of their purpose. Comprehensive descriptions increase the chances of a pull request being merged quickly and without additional clarification requests.
3. Commits must be accompanied by meaningful commit messages. Please see the [Mage-OS Magento Pull Request Template](https://github.com/mage-os/mageos-magento2/blob/HEAD/.github/PULL_REQUEST_TEMPLATE.md) for more information.
4. PRs which include bug fixes must be accompanied with a step-by-step description of how to reproduce the bug.
5. PRs which include new logic or new features must be submitted along with:
   * Unit/integration test coverage
   * Proposed documentation updates in [Mage-OS DevDocs](https://devdocs.mage-os.org/docs/main) where applicable. Parallel Magento Open Source developer docs live at [docs.magento-opensource.com](https://docs.magento-opensource.com/developer/).
6. For larger features or changes, please [open an issue](https://github.com/mage-os/mageos-magento2/issues) to discuss the proposed changes prior to development. This may prevent duplicate or unnecessary effort and allow other contributors to provide input.
7. All automated tests must pass.

## Contribution process

If you are a new GitHub user, we recommend that you create your own [free GitHub account](https://github.com/signup).
This will allow you to collaborate with the Mage-OS Magento 2 development team, fork the Mage-OS Magento 2 project and send pull requests.

1. Search current [listed issues](https://github.com/mage-os/mageos-magento2/issues) (open or closed) for similar proposals of intended contribution before starting work on a new contribution.
2. Create and test your work.
3. Fork the [Mage-OS Magento 2 repository](https://github.com/mage-os/mageos-magento2), push your branch, and open a pull request. See the [Mage-OS contributing guide](https://mage-os.org/community/contributing/) for the recommended workflow.
4. Once your contribution is received the Mage-OS Magento 2 development team will review the contribution and collaborate with you as needed.

## Review of pull requests from new authors

A pull request needs approvals from two maintainers if its author has no merged pull request in the `mage-os` organization yet, or has a GitHub account that is less than 180 days old.
This protects the core against malicious code. It is not a judgement about the author, and it does not apply to people with write access to this repository.

Both reviewers check the latest commit for security issues, even if the code looks fine. Look closely at:

* GitHub workflows, `composer.json`, `composer.lock` and other dependency or build files
* `setup/` and other code that runs during installation, upgrade or deployment
* Deserialization, dynamic code or command execution, file access and outbound requests
* Authentication, permissions, payment and customer data
* Encoded or minified content, and changes the description does not mention

The `PR author check` status shows how many approvals of the latest commit there are. A new commit needs new approvals.

## Code of Conduct

Please note that this project is released with a Contributor Code of Conduct. We expect you to agree to its terms when participating in this project.
The full text is available in [`CODE_OF_CONDUCT.md`](CODE_OF_CONDUCT.md).

## Connecting with Community!

If you have any questions, join us on [Discord](https://mage-os.org/discord-channel/) — channels include #tech, #help, and general chat.

Need a project to work on? Browse [open issues](https://github.com/mage-os/mageos-magento2/issues), check the [community modules directory](https://mage-os.org/community-modules-directory/), or visit [mage-os.org](https://mage-os.org).
